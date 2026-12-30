<?php

namespace App\Http\Controllers;

use App\Models\PasskeyCredential;
use App\Support\AppSettings;
use App\Support\SecurityMonitor;
use App\Support\WebAuthn;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Biometrik web = Passkey/WebAuthn (sidik jari/wajah/PIN perangkat).
 * Aktif per akun di Pengaturan Akun, login 1 klik di halaman Masuk.
 * Wajib HTTPS production (RP ID = domain) atau localhost untuk tes.
 */
class PasskeyController extends Controller
{
    private function rpId(Request $request): string
    {
        return AppSettings::get('passkey_rp_id') ?: $request->getHost();
    }

    private function origin(Request $request): string
    {
        return $request->getSchemeAndHttpHost();
    }

    private function newChallenge(Request $request, string $key): string
    {
        $challenge = WebAuthn::b64urlEncode(random_bytes(32));
        $request->session()->put($key, [
            'challenge' => $challenge,
            'expires' => now()->addMinutes(5)->timestamp,
        ]);

        return $challenge;
    }

    private function pullChallenge(Request $request, string $key): ?string
    {
        $data = $request->session()->pull($key); // sekali pakai
        if (! is_array($data) || ($data['expires'] ?? 0) < now()->timestamp) {
            return null;
        }

        return $data['challenge'] ?? null;
    }

    /** Opsi pendaftaran passkey untuk user yang sedang login. */
    public function registerOptions(Request $request): JsonResponse
    {
        abort_unless(AppSettings::passkeyEnabled(), 403, 'Biometrik dimatikan Admin.');
        $user = $request->user();

        return response()->json([
            'challenge' => $this->newChallenge($request, 'passkey_register'),
            'rp' => ['id' => $this->rpId($request), 'name' => AppSettings::get('passkey_rp_name') ?: config('app.name', 'CATCPNS')],
            'user' => [
                'id' => WebAuthn::b64urlEncode((string) $user->id),
                'name' => $user->email,
                'displayName' => $user->name,
            ],
            'pubKeyCredParams' => [
                ['type' => 'public-key', 'alg' => -7],   // ES256
                ['type' => 'public-key', 'alg' => -257], // RS256
            ],
            'authenticatorSelection' => [
                'residentKey' => 'required',
                'requireResidentKey' => true,
                'userVerification' => 'required',
            ],
            'excludeCredentials' => $user->passkeys->map(fn ($p) => [
                'type' => 'public-key', 'id' => $p->credential_id,
            ])->values(),
            'timeout' => 120000,
            'attestation' => 'none',
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        abort_unless(AppSettings::passkeyEnabled(), 403, 'Biometrik dimatikan Admin.');
        $data = $request->validate([
            'id' => ['required', 'string', 'max:1024'],
            'response.attestationObject' => ['required', 'string'],
            'response.clientDataJSON' => ['required', 'string'],
            'response.transports' => ['nullable', 'array'],
            'name' => ['nullable', 'string', 'max:80'],
        ]);

        $challenge = $this->pullChallenge($request, 'passkey_register');
        if (! $challenge) {
            return response()->json(['message' => 'Sesi pendaftaran kedaluwarsa. Coba lagi.'], 422);
        }

        try {
            $verified = WebAuthn::verifyRegistration(
                $data['response']['attestationObject'],
                $data['response']['clientDataJSON'],
                $challenge,
                $this->rpId($request),
                $this->origin($request),
            );
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Passkey gagal diverifikasi: '.$e->getMessage()], 422);
        }

        if (! hash_equals($verified['credential_id'], $data['id'])) {
            return response()->json(['message' => 'Credential tidak cocok.'], 422);
        }
        if (PasskeyCredential::where('credential_id', $verified['credential_id'])->exists()) {
            return response()->json(['message' => 'Perangkat ini sudah terdaftar.'], 422);
        }

        $request->user()->passkeys()->create([
            'credential_id' => $verified['credential_id'],
            'public_key_pem' => $verified['public_key_pem'],
            'sign_count' => $verified['sign_count'],
            'name' => $data['name'] ?? 'Perangkat ini',
            'transports' => $data['response']['transports'] ?? null,
        ]);

        return response()->json(['ok' => true, 'message' => 'Biometrik aktif. Login berikutnya cukup 1 klik.']);
    }

    /** Opsi login 1 klik (discoverable credential, tanpa isi email). */
    public function loginOptions(Request $request): JsonResponse
    {
        abort_unless(AppSettings::passkeyEnabled(), 403, 'Biometrik dimatikan Admin.');
        return response()->json([
            'challenge' => $this->newChallenge($request, 'passkey_login'),
            'rpId' => $this->rpId($request),
            'userVerification' => 'required',
            'timeout' => 120000,
        ]);
    }

    public function login(Request $request): JsonResponse
    {
        abort_unless(AppSettings::passkeyEnabled(), 403, 'Biometrik dimatikan Admin.');
        $data = $request->validate([
            'id' => ['required', 'string', 'max:1024'],
            'response.authenticatorData' => ['required', 'string'],
            'response.clientDataJSON' => ['required', 'string'],
            'response.signature' => ['required', 'string'],
            'response.userHandle' => ['nullable', 'string'],
        ]);

        $challenge = $this->pullChallenge($request, 'passkey_login');
        if (! $challenge) {
            return response()->json(['message' => 'Sesi login kedaluwarsa. Coba lagi.'], 422);
        }

        $credential = PasskeyCredential::with('user')
            ->where('credential_id', $data['id'])->first();
        if (! $credential || ! $credential->user) {
            SecurityMonitor::loginFailed($request, 'passkey:'.substr(hash('sha256', $data['id']), 0, 24), 'passkey');
            return response()->json(['message' => 'Passkey tidak dikenali. Aktifkan dulu di Pengaturan Akun.'], 422);
        }

        $userHandle = $data['response']['userHandle'] ?? null;
        if ($userHandle && WebAuthn::b64urlDecode($userHandle) !== (string) $credential->user_id) {
            SecurityMonitor::loginFailed($request, $credential->user->email, 'passkey');
            return response()->json(['message' => 'Passkey tidak cocok dengan akun.'], 422);
        }

        try {
            $signCount = WebAuthn::verifyAssertion(
                $data['response']['authenticatorData'],
                $data['response']['clientDataJSON'],
                $data['response']['signature'],
                $challenge,
                $this->rpId($request),
                $this->origin($request),
                $credential->public_key_pem,
                $credential->sign_count,
            );
        } catch (\Throwable $e) {
            $locked = SecurityMonitor::loginFailed($request, $credential->user->email, 'passkey');
            return response()->json(['message' => $locked ? 'Login biometrik dibanned sementara '.$locked->remainingMinutes().' menit.' : 'Login biometrik gagal: '.$e->getMessage()], $locked ? 429 : 422);
        }

        if ($locked = SecurityMonitor::lockedFor($request, $credential->user->email)) {
            return response()->json(['message' => 'Terlalu banyak login gagal. Coba lagi dalam '.$locked->remainingMinutes().' menit.'], 429);
        }
        SecurityMonitor::loginSucceeded($request, $credential->user->email);
        $credential->update(['sign_count' => $signCount, 'last_used_at' => now()]);
        Auth::login($credential->user, true);
        $request->session()->regenerate();

        return response()->json(['ok' => true, 'redirect' => route('dashboard')]);
    }

    public function destroy(Request $request, PasskeyCredential $passkey): RedirectResponse
    {
        abort_unless($passkey->user_id === $request->user()->id, 403);
        $passkey->delete();

        return back()->with('success', 'Biometrik perangkat itu dimatikan.');
    }
}
