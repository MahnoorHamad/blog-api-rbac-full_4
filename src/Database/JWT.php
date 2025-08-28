<?php
// src/Database/JWT.php - lightweight JWT implementation (HS256)
require_once __DIR__ . '/../../config/config.php';

class JWT {
    private static function base64UrlEncode(string $data): string {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $data): string {
        $remainder = strlen($data) % 4;
        if ($remainder) $data .= str_repeat('=', 4 - $remainder);
        return base64_decode(strtr($data, '-_', '+/'));
    }

    public static function encode(array $payload): string {
        $header = ['alg' => JWT_ALGO, 'typ' => 'JWT'];
        $header_encoded = self::base64UrlEncode(json_encode($header));
        $payload_encoded = self::base64UrlEncode(json_encode($payload));
        $signature = hash_hmac('sha256', $header_encoded . '.' . $payload_encoded, JWT_SECRET, true);
        $signature_encoded = self::base64UrlEncode($signature);
        return $header_encoded . '.' . $payload_encoded . '.' . $signature_encoded;
    }

    public static function decode(string $token): ?array {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return null;
        list($header_b64, $payload_b64, $sig_b64) = $parts;
        $payload_json = self::base64UrlDecode($payload_b64);
        $payload = json_decode($payload_json, true);
        if (!$payload) return null;
        $signature_check = self::base64UrlEncode(hash_hmac('sha256', $header_b64 . '.' . $payload_b64, JWT_SECRET, true));
        if (!hash_equals($signature_check, $sig_b64)) return null;
        return $payload;
    }
}
