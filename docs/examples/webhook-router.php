<?php
/**
 * Webhook router pusat Sumopod (PHP, tanpa framework).
 *
 * Dipasang sebagai handler mikaylatech.web.id/webhook — URL webhook yang
 * SUDAH terdaftar di Sumopod tidak diubah/ditimpa. Router ini hanya
 * meneruskan body apa adanya berdasarkan prefix order_id:
 *   CATCPNS-*    -> https://catcpns.mikaylatech.web.id/donasi/webhook
 *   lainnya      -> handler lama (POS), pindahkan handler lama ke URL
 *                   internal mis. https://mikaylatech.web.id/webhook-pos
 *   payment.test -> diteruskan ke keduanya (tidak ada order_id)
 *
 * Header X-Webhook-Token dan Svix diteruskan utuh, jadi verifikasi tetap
 * dilakukan aplikasi tujuan. Tidak ada secret di file ini.
 *
 * Cara pasang (Apache/Nginx+PHP-FPM): taruh file ini di folder domain utama,
 * arahkan path /webhook ke file ini, dan sesuaikan POS_WEBHOOK_URL di bawah
 * (atau lewat environment variable) ke alamat handler lama yang baru.
 */

$catcpnsUrl = getenv('CATCPNS_WEBHOOK_URL')
    ?: 'https://catcpns.mikaylatech.web.id/donasi/webhook';
$posUrl = getenv('POS_WEBHOOK_URL')
    ?: 'https://mikaylatech.web.id/webhook-pos'; // <-- handler lama dipindah ke sini

$rawBody = file_get_contents('php://input') ?: '';
$payload = json_decode($rawBody, true);
$type = is_array($payload) ? (string) ($payload['event_type'] ?? $payload['type'] ?? '') : '';
$orderId = is_array($payload)
    ? (string) ($payload['data']['order_id'] ?? $payload['order_id'] ?? '')
    : '';

$forward = static function (string $url) use ($rawBody): array {
    $headers = ['Content-Type: ' . ($_SERVER['CONTENT_TYPE'] ?? 'application/json')];
    foreach (['HTTP_X_WEBHOOK_TOKEN' => 'X-Webhook-Token',
              'HTTP_SVIX_ID' => 'svix-id',
              'HTTP_SVIX_TIMESTAMP' => 'svix-timestamp',
              'HTTP_SVIX_SIGNATURE' => 'svix-signature'] as $serverKey => $name) {
        if (!empty($_SERVER[$serverKey])) {
            $headers[] = $name . ': ' . $_SERVER[$serverKey];
        }
    }
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $rawBody,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 8,
    ]);
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    return [$status ?: 502, $body === false ? '{"ok":false}' : $body];
};

header('Content-Type: application/json');

if ($type === 'payment.test') {
    [$s1] = $forward($catcpnsUrl);
    [$s2] = $forward($posUrl);
    $ok = ($s1 >= 200 && $s1 < 300) || ($s2 >= 200 && $s2 < 300);
    http_response_code($ok ? 200 : 502);
    echo json_encode(['ok' => $ok, 'test' => true]);
    exit;
}

[$status, $body] = $forward(str_starts_with($orderId, 'CATCPNS-') ? $catcpnsUrl : $posUrl);
http_response_code($status);
echo $body;
