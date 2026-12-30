<?php

namespace Tests\Unit;

use App\Support\WebAuthn;
use PHPUnit\Framework\TestCase;

class WebAuthnTest extends TestCase
{
    public function test_cbor_and_base64url_roundtrip(): void
    {
        $offset = 0;
        // map {1: 2, -1: h'0102'}
        $decoded = WebAuthn::cborDecode(hex2bin('a201022001420102'), $offset);
        $this->assertSame(2, $decoded[1]);
        $this->assertSame("\x01\x02", $decoded[-1]);
        $this->assertSame('abc', WebAuthn::b64urlDecode(WebAuthn::b64urlEncode('abc')));
    }

    public function test_es256_assertion_signature_and_challenge(): void
    {
        $key = openssl_pkey_new(['curve_name' => 'prime256v1', 'private_key_type' => OPENSSL_KEYTYPE_EC]);
        $details = openssl_pkey_get_details($key);
        $pem = WebAuthn::coseToPem([
            1 => 2, 3 => -7, -1 => 1,
            -2 => str_pad($details['ec']['x'], 32, "\x00", STR_PAD_LEFT),
            -3 => str_pad($details['ec']['y'], 32, "\x00", STR_PAD_LEFT),
        ]);

        $challenge = WebAuthn::b64urlEncode(random_bytes(32));
        $clientJson = json_encode([
            'type' => 'webauthn.get',
            'challenge' => $challenge,
            'origin' => 'https://catcpns.mikaylatech.web.id',
        ]);
        // rpIdHash + flags UP|UV + signCount 1
        $authData = hash('sha256', 'catcpns.mikaylatech.web.id', true).chr(0x05).pack('N', 1);
        openssl_sign($authData.hash('sha256', $clientJson, true), $signature, $key, OPENSSL_ALGO_SHA256);

        $count = WebAuthn::verifyAssertion(
            WebAuthn::b64urlEncode($authData),
            WebAuthn::b64urlEncode($clientJson),
            WebAuthn::b64urlEncode($signature),
            $challenge,
            'catcpns.mikaylatech.web.id',
            'https://catcpns.mikaylatech.web.id',
            $pem,
            0,
        );
        $this->assertSame(1, $count);

        $this->expectException(\InvalidArgumentException::class);
        WebAuthn::verifyAssertion(
            WebAuthn::b64urlEncode($authData),
            WebAuthn::b64urlEncode($clientJson),
            WebAuthn::b64urlEncode($signature),
            WebAuthn::b64urlEncode(random_bytes(32)), // challenge salah
            'catcpns.mikaylatech.web.id',
            'https://catcpns.mikaylatech.web.id',
            $pem,
            0,
        );
    }
}
