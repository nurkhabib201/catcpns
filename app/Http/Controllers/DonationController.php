<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Setting;
use App\Support\AppSettings;
use App\Support\SecurityMonitor;
use App\Support\Turnstile;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DonationController extends Controller
{
    /** Halaman donasi publik: bisa dibuka di luar maupun di dalam login. */
    public function index(): View
    {
        return view('donation', [
            'donationLink' => $this->setting('donation_link'),
            'donationMessage' => $this->setting('donation_message')
                ?: 'CATCPNS gratis untuk semua. Donasi seikhlasnya bantu server dan soal baru tetap jalan.',
            'qrisActive' => $this->qrisActive(),
        ]);
    }

    /** Buat payment link QRIS Sumopod (server-side, API key dari Setting Admin, terenkripsi). */
    public function checkout(Request $request): RedirectResponse
    {
        if (! $this->qrisActive()) {
            return back()->with('error', 'Donasi QRIS belum aktif.');
        }
        if (! Turnstile::verify($request)) {
            return back()->withInput()->with('error', 'Verifikasi Cloudflare gagal. Coba lagi.');
        }

        // Nominal/order/status tidak boleh ditentukan/diubah dari browser.
        if ($request->hasAny(['order_id', 'status', 'paid', 'payment_id', 'amount_paid', 'currency'])) {
            SecurityMonitor::record($request, 'qris_tamper', 'Percobaan mengubah order/status/nominal QRIS dari browser diblokir', 'blocked', 'high');
            return back()->withInput()->with('error', 'Permintaan donasi tidak valid.');
        }
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'name' => ['nullable', 'string', 'max:80'],
            'email' => ['nullable', 'email', 'max:120'],
        ]);

        // Prefix jelas agar webhook router pusat bisa membedakan donasi
        // CATCPNS dari pembayaran POS/aplikasi lain di akun Sumopod yang sama.
        $orderId = 'CATCPNS-DONASI-'.now()->format('YmdHis').'-'.strtoupper(Str::random(6));
        $mode = strtolower((string) AppSettings::get('sumopod_mode', 'sandbox'));
        $base = ($mode === 'live' ? 'https://api-pay.sumopod.com' : 'https://api-pay-sandbox.sumopod.com');

        try {
            $response = Http::timeout(15)
                ->withHeaders(['x-api-key' => AppSettings::get('sumopod_api_key')])
                ->post(rtrim($base, '/').'/api/v1/payments', [
                    'order_id' => $orderId,
                    'amount' => (int) $data['amount'],
                    'currency' => 'IDR',
                    'expires_in_hours' => 24,
                    'payment_method_type_code' => 'QRIS',
                    'success_return_url' => url('/donasi?status=terima-kasih&order='.$orderId),
                    'cancel_return_url' => url('/donasi'),
                ]);
        } catch (\Throwable) {
            return back()->withInput()->with('error', 'Server pembayaran belum bisa dihubungi. Coba lagi sebentar.');
        }

        $link = $response->json('payment_link_url') ?? $response->json('data.payment_link_url');
        if (! $response->successful() || ! $link) {
            return back()->withInput()->with('error', 'QRIS belum bisa dibuat. Coba lagi sebentar.');
        }

        Donation::create([
            'order_id' => $orderId,
            'user_id' => $request->user()?->id,
            'name' => $data['name'] ?? $request->user()?->name,
            'email' => $data['email'] ?? $request->user()?->email,
            'amount' => (int) $data['amount'],
            'status' => 'pending',
            'payment_id' => $response->json('payment_id') ?? $response->json('data.payment_id'),
            'payment_link_url' => $link,
        ]);

        return redirect()->away($link);
    }

    /** Status donasi untuk dicek halaman terima kasih. */
    public function status(string $order): JsonResponse
    {
        $donation = Donation::where('order_id', $order)->first();
        if (! $donation) {
            SecurityMonitor::record(request(), 'qris_order_probe', 'Cek status order QRIS tidak dikenal: '.substr($order, 0, 60), 'blocked', 'medium');
            return response()->json(['ok' => false], 404);
        }

        return response()->json([
            'ok' => true,
            'status' => $donation->status,
            'amount' => $donation->amount,
        ]);
    }

    /** Webhook Sumopod: verifikasi token dan/atau signature Svix. */
    public function webhook(Request $request): JsonResponse
    {
        if (! $this->verifyWebhook($request)) {
            SecurityMonitor::record($request, 'qris_webhook_forgery', 'Webhook QRIS palsu / signature-token gagal diverifikasi', 'blocked', 'critical');
            return response()->json(['ok' => false], 401);
        }

        $type = (string) ($request->input('event_type') ?? $request->input('type') ?? '');
        $data = (array) ($request->input('data') ?? $request->all());

        if ($type === 'payment.test') {
            return response()->json(['ok' => true, 'test' => true]);
        }

        $donation = Donation::where('order_id', (string) ($data['order_id'] ?? ''))->first();
        if (! $donation) {
            SecurityMonitor::record($request, 'qris_order_mismatch', 'Webhook QRIS order tidak cocok: '.substr((string) ($data['order_id'] ?? ''), 0, 60), 'blocked', 'high');
            return response()->json(['ok' => true, 'ignored' => true]);
        }

        if ($type === 'payment.completed') {
            if ((int) ($data['amount'] ?? 0) !== $donation->amount || strtoupper((string) ($data['currency'] ?? 'IDR')) !== 'IDR') {
                SecurityMonitor::record($request, 'qris_amount_tamper', 'Nominal/mata uang webhook QRIS diubah untuk order '.$donation->order_id, 'blocked', 'critical');
                return response()->json(['ok' => true, 'ignored' => true, 'reason' => 'amount_mismatch']);
            }
            if ($donation->status === 'paid') {
                SecurityMonitor::record($request, 'qris_webhook_replay', 'Webhook QRIS lunas diulang untuk order '.$donation->order_id, 'ignored', 'medium');
            }
            if ($donation->status !== 'paid') {
                $donation->update([
                    'status' => 'paid',
                    'payment_id' => (string) ($data['payment_id'] ?? '') ?: null,
                    'paid_at' => isset($data['paid_at']) ? now()->parse($data['paid_at']) : now(),
                ]);
            }
        } elseif ($type === 'payment.failed' && $donation->status === 'pending') {
            $donation->update(['status' => 'failed']);
        } elseif ($type === 'payment.cancelled' && $donation->status === 'pending') {
            $donation->update(['status' => 'cancelled']);
        } elseif ($type === 'payment.expired' && $donation->status === 'pending') {
            $donation->update(['status' => 'expired']);
        }

        return response()->json(['ok' => true]);
    }

    /** Admin: atur link donasi manual + lihat dashboard pemasukan & riwayat QRIS. */
    public function adminSettings(Request $request): View
    {
        $tz = 'Asia/Jakarta';
        $appTz = config('app.timezone', 'UTC');
        $now = CarbonImmutable::now($tz);

        $sumPaidBetween = function (CarbonImmutable $start, CarbonImmutable $end) use ($appTz): array {
            $query = Donation::where('status', 'paid')
                ->whereRaw('COALESCE(paid_at, created_at) BETWEEN ? AND ?', [
                    $start->setTimezone($appTz)->toDateTimeString(),
                    $end->setTimezone($appTz)->toDateTimeString(),
                ]);

            return [
                'amount' => (int) (clone $query)->sum('amount'),
                'count' => (int) (clone $query)->count(),
            ];
        };

        $donationStats = [
            'today' => $sumPaidBetween($now->startOfDay(), $now->endOfDay()),
            'month' => $sumPaidBetween($now->startOfMonth(), $now->endOfMonth()),
            'year' => $sumPaidBetween($now->startOfYear(), $now->endOfYear()),
            'total' => [
                'amount' => (int) Donation::where('status', 'paid')->sum('amount'),
                'count' => (int) Donation::where('status', 'paid')->count(),
            ],
        ];

        $filterDate = trim((string) $request->query('date', ''));
        $filterMonth = trim((string) $request->query('month', ''));
        $filterStatus = trim((string) $request->query('status', ''));

        $query = Donation::query()->latest();

        if ($filterDate !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filterDate)) {
            $d = CarbonImmutable::createFromFormat('Y-m-d', $filterDate, $tz);
            $query->whereBetween('created_at', [
                $d->startOfDay()->setTimezone($appTz),
                $d->endOfDay()->setTimezone($appTz),
            ]);
        } elseif ($filterMonth !== '' && preg_match('/^\d{4}-\d{2}$/', $filterMonth)) {
            $m = CarbonImmutable::createFromFormat('Y-m', $filterMonth, $tz);
            $query->whereBetween('created_at', [
                $m->startOfMonth()->setTimezone($appTz),
                $m->endOfMonth()->setTimezone($appTz),
            ]);
        } else {
            $filterDate = '';
            $filterMonth = '';
        }

        if (in_array($filterStatus, ['paid', 'pending', 'cancelled', 'expired', 'failed'], true)) {
            $query->where('status', $filterStatus);
        } else {
            $filterStatus = '';
        }

        $filteredPaid = (int) (clone $query)->where('status', 'paid')->sum('amount');
        $donations = $query->paginate(10)->withQueryString();

        return view('admin.donation', [
            'donationLink' => $this->setting('donation_link'),
            'donationMessage' => $this->setting('donation_message'),
            'qrisActive' => $this->qrisActive(),
            'sumopodMode' => strtolower((string) AppSettings::get('sumopod_mode', 'sandbox')),
            'webhookUrl' => url('/donasi/webhook'),
            'donations' => $donations,
            'donationStats' => $donationStats,
            'totalPaid' => $donationStats['total']['amount'],
            'filteredPaid' => $filteredPaid,
            'filterDate' => $filterDate,
            'filterMonth' => $filterMonth,
            'filterStatus' => $filterStatus,
            'nowJakarta' => $now,
        ]);
    }

    public function updateAdminSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'donation_link' => ['nullable', 'url', 'max:500'],
            'donation_message' => ['nullable', 'string', 'max:300'],
        ]);

        $link = trim((string) ($data['donation_link'] ?? ''));
        if ($link !== '' && ! Str::startsWith($link, ['https://', 'http://localhost', 'http://127.0.0.1'])) {
            return back()->withInput()->with('error', 'Link donasi harus diawali https://');
        }

        Setting::setValue('donation_link', $link);
        Setting::setValue('donation_message', trim((string) ($data['donation_message'] ?? '')));

        return back()->with('success', 'Pengaturan donasi tersimpan.');
    }

    /**
     * Fallback bila webhook telat/tidak sampai: admin menandai lunas manual
     * SETELAH mengecek pembayaran benar-benar masuk di dashboard Sumopod.
     * (Sumopod tidak punya API cek status, jadi polling halaman donasi hanya
     * membaca status lokal yang diperbarui webhook atau tombol ini.)
     */
    public function markPaidManually(Donation $donation): RedirectResponse
    {
        if ($donation->status === 'pending') {
            $donation->update(['status' => 'paid', 'paid_at' => now()]);
        }

        return back()->with('success', 'Donasi '.$donation->order_id.' ditandai lunas.');
    }

    private function qrisActive(): bool
    {
        return filled(AppSettings::get('sumopod_api_key'));
    }

    private function setting(string $key): ?string
    {
        try {
            $value = Setting::getValue($key);
        } catch (\Throwable) {
            return null;
        }

        return filled($value) ? $value : null;
    }

    private function verifyWebhook(Request $request): bool
    {
        $token = (string) AppSettings::get('sumopod_webhook_token');
        $secret = (string) AppSettings::get('sumopod_webhook_secret');
        if ($token === '' && $secret === '') {
            return false;
        }

        if ($token !== '' && hash_equals($token, (string) $request->header('x-webhook-token'))) {
            return true;
        }

        if ($secret !== '') {
            $id = (string) $request->header('svix-id');
            $timestamp = (string) $request->header('svix-timestamp');
            $signature = (string) $request->header('svix-signature');
            if ($id !== '' && $timestamp !== '' && $signature !== '') {
                $key = Str::startsWith($secret, 'whsec_')
                    ? base64_decode(substr($secret, 6), true)
                    : $secret;
                if ($key !== false) {
                    $expected = base64_encode(hash_hmac('sha256', "{$id}.{$timestamp}.{$request->getContent()}", $key, true));
                    foreach (explode(' ', $signature) as $part) {
                        $candidate = explode(',', $part)[1] ?? '';
                        if ($candidate !== '' && hash_equals($expected, $candidate)) {
                            return true;
                        }
                    }
                }
            }
        }

        return false;
    }
}
