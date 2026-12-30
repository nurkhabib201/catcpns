<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentGatewayController extends Controller
{
    public const PLANS = [
        'fokus' => ['name' => 'Fokus TWK/TIU/TKP', 'amount' => 15000, 'days' => 90],
        'pejuang' => ['name' => 'Pejuang SKD', 'amount' => 35000, 'days' => 180],
        'pro' => ['name' => 'Komplit Pro', 'amount' => 59000, 'days' => 365],
    ];

    public function settings(): View
    {
        $config = [
            'enabled' => Setting::getValue('sumopod_enabled', '1'),
            'mode' => Setting::getValue('sumopod_mode', 'sandbox'),
            'base_url' => Setting::getValue('sumopod_base_url', 'https://api.sumopod.com'),
            'merchant_id' => Setting::getValue('sumopod_merchant_id', ''),
            'api_key' => Setting::getValue('sumopod_api_key', ''),
            'webhook_secret' => Setting::getValue('sumopod_webhook_secret', ''),
            'webhook_url' => url('/webhooks/sumopod'),
            'callback_url' => url('/payment/callback'),
        ];

        return view('admin.payment-gateway', compact('config'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sumopod_enabled' => ['nullable', 'boolean'],
            'sumopod_mode' => ['required', 'in:sandbox,production'],
            'sumopod_base_url' => ['required', 'url', 'max:255'],
            'sumopod_merchant_id' => ['nullable', 'string', 'max:255'],
            'sumopod_api_key' => ['nullable', 'string', 'max:255'],
            'sumopod_webhook_secret' => ['nullable', 'string', 'max:255'],
        ]);

        Setting::setValue('sumopod_enabled', $request->boolean('sumopod_enabled') ? '1' : '0');
        Setting::setValue('sumopod_mode', $data['sumopod_mode']);
        Setting::setValue('sumopod_base_url', rtrim($data['sumopod_base_url'], '/'));
        Setting::setValue('sumopod_merchant_id', $data['sumopod_merchant_id'] ?? '');
        Setting::setValue('sumopod_api_key', $data['sumopod_api_key'] ?? '');
        Setting::setValue('sumopod_webhook_secret', $data['sumopod_webhook_secret'] ?? '');

        return back()->with('success', 'Pengaturan Payment Gateway SumoPod berhasil disimpan.');
    }

    public function transactions(): View
    {
        $transactions = Transaction::with('user')->latest()->paginate(20);

        return view('admin.transactions', compact('transactions'));
    }

    public function markPaid(Transaction $transaction): RedirectResponse
    {
        $this->activateTransaction($transaction);

        return back()->with('success', "Transaksi {$transaction->reference} ditandai Lunas dan paket peserta diaktifkan.");
    }

    public function checkout(string $plan = 'pejuang'): View
    {
        if (! array_key_exists($plan, self::PLANS)) {
            $plan = 'pejuang';
        }

        $selectedPlan = self::PLANS[$plan];
        $myTransactions = Transaction::where('user_id', Auth::id())->latest()->limit(5)->get();

        return view('payment.checkout', [
            'planCode' => $plan,
            'plan' => $selectedPlan,
            'plans' => self::PLANS,
            'myTransactions' => $myTransactions,
            'sumopodConfigured' => filled(Setting::getValue('sumopod_api_key')),
        ]);
    }

    public function processCheckout(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'plan_code' => ['required', 'in:fokus,pejuang,pro'],
        ]);

        $plan = self::PLANS[$data['plan_code']];
        $reference = 'INV-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));

        $baseUrl = rtrim(Setting::getValue('sumopod_base_url', 'https://api.sumopod.com'), '/');
        $apiKey = Setting::getValue('sumopod_api_key', '');
        $merchantId = Setting::getValue('sumopod_merchant_id', '');

        $paymentUrl = null;
        $externalId = null;
        $payload = [];

        if (filled($apiKey)) {
            try {
                $response = Http::timeout(10)
                    ->withToken($apiKey)
                    ->acceptJson()
                    ->post("{$baseUrl}/v1/payments", [
                        'merchant_id' => $merchantId,
                        'reference' => $reference,
                        'amount' => $plan['amount'],
                        'payment_method' => 'QRIS',
                        'customer_name' => Auth::user()->name,
                        'customer_email' => Auth::user()->email,
                        'webhook_url' => url('/webhooks/sumopod'),
                        'callback_url' => url('/payment/callback'),
                    ]);

                if ($response->successful()) {
                    $json = $response->json();
                    $paymentUrl = $json['payment_url'] ?? $json['data']['payment_url'] ?? null;
                    $externalId = $json['id'] ?? $json['data']['id'] ?? null;
                    $payload = $json;
                }
            } catch (\Throwable $e) {
                $payload = ['error' => $e->getMessage()];
            }
        }

        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'reference' => $reference,
            'external_id' => $externalId,
            'plan_code' => $data['plan_code'],
            'plan_name' => $plan['name'],
            'amount' => $plan['amount'],
            'payment_method' => 'QRIS',
            'status' => 'pending',
            'payment_url' => $paymentUrl,
            'payload' => $payload,
        ]);

        if ($paymentUrl) {
            return redirect()->away($paymentUrl);
        }

        return redirect()->route('payment.checkout', $data['plan_code'])
            ->with('info', "Invoice {$transaction->reference} berhasil dibuat (Rp".number_format($transaction->amount, 0, ',', '.').'). Menunggu konfirmasi pembayaran QRIS / Webhook SumoPod.');
    }

    public function callback(Request $request): RedirectResponse
    {
        return redirect()->route('dashboard')
            ->with('info', 'Terima kasih! Status pembayaran Anda akan aktif otomatis setelah verifikasi webhook SumoPod.');
    }

    public function webhook(Request $request): JsonResponse
    {
        $secret = Setting::getValue('sumopod_webhook_secret', '');
        if (filled($secret)) {
            $incomingSignature = $request->header('X-Sumopod-Signature')
                ?? $request->header('X-Webhook-Secret')
                ?? $request->input('webhook_secret');

            $computed = hash_hmac('sha256', $request->getContent(), $secret);
            $valid = hash_equals($secret, (string) $incomingSignature)
                || hash_equals($computed, (string) $incomingSignature);

            if (! $valid) {
                return response()->json(['ok' => false, 'message' => 'Invalid signature'], 401);
            }
        }

        $reference = $request->input('reference') ?? $request->input('data.reference');
        $status = strtolower((string) ($request->input('status') ?? $request->input('data.status') ?? ''));

        $transaction = Transaction::where('reference', $reference)->first();
        if (! $transaction) {
            return response()->json(['ok' => false, 'message' => 'Transaction not found'], 404);
        }

        $transaction->update(['payload' => $request->all()]);

        if (in_array($status, ['paid', 'settled', 'success', 'completed'], true)) {
            $this->activateTransaction($transaction);
        } elseif (in_array($status, ['failed', 'expired', 'cancelled'], true)) {
            $transaction->update(['status' => $status === 'expired' ? 'expired' : 'failed']);
        }

        return response()->json(['ok' => true, 'reference' => $transaction->reference, 'status' => $transaction->status]);
    }

    private function activateTransaction(Transaction $transaction): void
    {
        if ($transaction->status !== 'paid') {
            $transaction->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        }

        $days = self::PLANS[$transaction->plan_code]['days'] ?? 180;
        $user = User::find($transaction->user_id);
        if ($user) {
            $user->update([
                'plan' => $transaction->plan_code,
                'plan_expires_at' => now()->addDays($days),
            ]);
        }
    }
}
