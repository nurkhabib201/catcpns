<?php

namespace App\Support;

/**
 * WebAuthn/Passkey minimal (attestation "none", ES256 + RS256).
 * Challenge sekali pakai dikelola controller lewat session.
 * Verifikasi: clientData (type/challenge/origin), rpIdHash,
 * flag user-presence + user-verification (biometrik/PIN perangkat),
 * dan signature assertion dengan public key tersimpan.
 */
class WebAuthn
{
    public static function b64urlEncode(string $bin): string
    {
        return rtrim(strtr(base64_encode($bin), '+/', '-_'), '=');
    }

    public static function b64urlDecode(string $s): string
    {
        $s = strtr($s, '-_', '+/');
        $pad = strlen($s) % 4;
        if ($pad) {
            $s .= str_repeat('=', 4 - $pad);
        }
        $out = base64_decode($s, true);

        return $out === false ? '' : $out;
    }

    /** Dekoder CBOR minimal: int, bytes, text, array, map, bool/null. */
    public static function cborDecode(string $data, int &$offset = 0): mixed
    {
        if ($offset >= strlen($data)) {
            throw new \InvalidArgumentException('CBOR kosong');
        }
        $initial = ord($data[$offset++]);
        $major = $initial >> 5;
        $minor = $initial & 0x1f;

        $readInt = function (int $bytes) use ($data, &$offset): int {
            $v = 0;
            for ($i = 0; $i < $bytes; $i++) {
                $v = ($v << 8) | ord($data[$offset++]);
            }

            return $v;
        };

        $arg = match (true) {
            $minor < 24 => $minor,
            $minor === 24 => $readInt(1),
            $minor === 25 => $major === 7 ? 0 : $readInt(2),
            $minor === 26 => $major === 7 ? 0 : $readInt(4),
            $minor === 27 => $major === 7 ? 0 : $readInt(8),
            default => throw new \InvalidArgumentException('CBOR tidak didukung'),
        };

        return match ($major) {
            0 => $arg,
            1 => -1 - $arg,
            2, 3 => self::take($data, $offset, $arg),
            4 => self::cborList($data, $offset, $arg),
            5 => self::cborMap($data, $offset, $arg),
            7 => match ($minor) {
                20 => false,
                21 => true,
                22, 23 => null,
                default => throw new \InvalidArgumentException('CBOR simple tidak didukung'),
            },
            default => throw new \InvalidArgumentException('CBOR major tidak didukung'),
        };
    }

    private static function take(string $data, int &$offset, int $len): string
    {
        $out = substr($data, $offset, $len);
        if (strlen($out) !== $len) {
            throw new \InvalidArgumentException('CBOR terpotong');
        }
        $offset += $len;

        return $out;
    }

    private static function cborList(string $data, int &$offset, int $count): array
    {
        $out = [];
        for ($i = 0; $i < $count; $i++) {
            $out[] = self::cborDecode($data, $offset);
        }

        return $out;
    }

    private static function cborMap(string $data, int &$offset, int $count): array
    {
        $out = [];
        for ($i = 0; $i < $count; $i++) {
            $key = self::cborDecode($data, $offset);
            $out[$key] = self::cborDecode($data, $offset);
        }

        return $out;
    }

    private static function checkClientData(string $json, string $type, string $challengeB64, string $origin): void
    {
        $client = json_decode($json, true);
        if (! is_array($client)
            || ($client['type'] ?? null) !== $type
            || ! hash_equals($challengeB64, (string) ($client['challenge'] ?? ''))
            || ($client['origin'] ?? null) !== $origin) {
            throw new \InvalidArgumentException('clientData tidak cocok');
        }
    }

    /** @return array{rpIdHash:string,flags:int,signCount:int,rest:string} */
    private static function parseAuthData(string $authData, string $rpId): array
    {
        if (strlen($authData) < 37) {
            throw new \InvalidArgumentException('authenticatorData terlalu pendek');
        }
        $rpIdHash = substr($authData, 0, 32);
        if (! hash_equals(hash('sha256', $rpId, true), $rpIdHash)) {
            throw new \InvalidArgumentException('rpIdHash tidak cocok');
        }
        $flags = ord($authData[32]);
        // UP (0x01) + UV (0x04): biometrik/PIN perangkat wajib terverifikasi.
        if (($flags & 0x01) === 0 || ($flags & 0x04) === 0) {
            throw new \InvalidArgumentException('Verifikasi biometrik perangkat belum dilakukan');
        }
        $signCount = unpack('N', substr($authData, 33, 4))[1];

        return ['flags' => $flags, 'signCount' => $signCount, 'rest' => substr($authData, 37)];
    }

    /**
     * Verifikasi pendaftaran passkey.
     * @return array{credential_id:string,public_key_pem:string,sign_count:int}
     */
    public static function verifyRegistration(
        string $attestationObjectB64,
        string $clientDataJsonB64,
        string $challengeB64,
        string $rpId,
        string $origin,
    ): array {
        $clientJson = self::b64urlDecode($clientDataJsonB64);
        self::checkClientData($clientJson, 'webauthn.create', $challengeB64, $origin);

        $offset = 0;
        $attestation = self::cborDecode(self::b64urlDecode($attestationObjectB64), $offset);
        if (! is_array($attestation) || ($attestation['fmt'] ?? null) !== 'none' || ! isset($attestation['authData'])) {
            throw new \InvalidArgumentException('Format attestation tidak didukung');
        }

        $parsed = self::parseAuthData($attestation['authData'], $rpId);
        if (($parsed['flags'] & 0x40) === 0) { // AT: attested credential data
            throw new \InvalidArgumentException('Credential data tidak ada');
        }
        $rest = $parsed['rest'];
        if (strlen($rest) < 18) {
            throw new \InvalidArgumentException('Credential data terpotong');
        }
        // aaguid 16 byte, lalu panjang credential id 2 byte
        $credLen = unpack('n', substr($rest, 16, 2))[1];
        $credentialId = substr($rest, 18, $credLen);
        if (strlen($credentialId) !== $credLen || $credLen === 0) {
            throw new \InvalidArgumentException('Credential id tidak valid');
        }
        $coseOffset = 0;
        $coseKey = self::cborDecode(substr($rest, 18 + $credLen), $coseOffset);

        return [
            'credential_id' => self::b64urlEncode($credentialId),
            'public_key_pem' => self::coseToPem($coseKey),
            'sign_count' => $parsed['signCount'],
        ];
    }

    /** COSE_Key EC2 P-256 (ES256) atau RSA (RS256) -> PEM SubjectPublicKeyInfo. */
    public static function coseToPem(array $cose): string
    {
        $kty = $cose[1] ?? null;
        $alg = $cose[3] ?? null;

        if ($kty === 2 && $alg === -7) { // EC2 / ES256
            $x = $cose[-2] ?? '';
            $y = $cose[-3] ?? '';
            if (strlen($x) !== 32 || strlen($y) !== 32 || ($cose[-1] ?? null) !== 1) {
                throw new \InvalidArgumentException('Kunci EC tidak valid');
            }
            $der = hex2bin('3059301306072a8648ce3d020106082a8648ce3d03010703420004').$x.$y;
        } elseif ($kty === 3 && $alg === -257) { // RSA / RS256
            $n = $cose[-1] ?? '';
            $e = $cose[-2] ?? '';
            if ($n === '' || $e === '') {
                throw new \InvalidArgumentException('Kunci RSA tidak valid');
            }
            $rsaPublicKey = self::derSequence(self::derInteger($n).self::derInteger($e));
            $der = self::derSequence(
                hex2bin('300d06092a864886f70d0101010500')
                .self::derBitString($rsaPublicKey)
            );
        } else {
            throw new \InvalidArgumentException('Algoritma passkey tidak didukung (pakai ES256/RS256)');
        }

        return "-----BEGIN PUBLIC KEY-----\n"
            .chunk_split(base64_encode($der), 64, "\n")
            ."-----END PUBLIC KEY-----\n";
    }

    private static function derLength(int $len): string
    {
        if ($len < 128) {
            return chr($len);
        }
        $bytes = '';
        while ($len > 0) {
            $bytes = chr($len & 0xff).$bytes;
            $len >>= 8;
        }

        return chr(0x80 | strlen($bytes)).$bytes;
    }

    private static function derSequence(string $content): string
    {
        return "\x30".self::derLength(strlen($content)).$content;
    }

    private static function derInteger(string $bytes): string
    {
        $bytes = ltrim($bytes, "\x00");
        if ($bytes === '' || (ord($bytes[0]) & 0x80)) {
            $bytes = "\x00".$bytes;
        }

        return "\x02".self::derLength(strlen($bytes)).$bytes;
    }

    private static function derBitString(string $content): string
    {
        $content = "\x00".$content;

        return "\x03".self::derLength(strlen($content)).$content;
    }

    /**
     * Verifikasi login passkey. Mengembalikan signCount baru.
     */
    public static function verifyAssertion(
        string $authenticatorDataB64,
        string $clientDataJsonB64,
        string $signatureB64,
        string $challengeB64,
        string $rpId,
        string $origin,
        string $publicKeyPem,
        int $storedSignCount,
    ): int {
        $clientJson = self::b64urlDecode($clientDataJsonB64);
        self::checkClientData($clientJson, 'webauthn.get', $challengeB64, $origin);

        $authData = self::b64urlDecode($authenticatorDataB64);
        $parsed = self::parseAuthData($authData, $rpId);

        $signed = $authData.hash('sha256', $clientJson, true);
        $ok = openssl_verify($signed, self::b64urlDecode($signatureB64), $publicKeyPem, OPENSSL_ALGO_SHA256);
        if ($ok !== 1) {
            throw new \InvalidArgumentException('Signature passkey tidak valid');
        }

        $count = $parsed['signCount'];
        if ($count > 0 && $storedSignCount > 0 && $count <= $storedSignCount) {
            throw new \InvalidArgumentException('Passkey terdeteksi dipakai ulang');
        }

        return $count;
    }
}
