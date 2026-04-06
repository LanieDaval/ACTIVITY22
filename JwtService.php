<?php

namespace App\Support;

class JwtService
{
    public static function encode(array $payload): string
    {
        $header = ['alg' => 'HS256', 'typ' => 'JWT'];

        $headerSegment = self::base64UrlEncode(json_encode($header, JSON_UNESCAPED_SLASHES));
        $payloadSegment = self::base64UrlEncode(json_encode($payload, JSON_UNESCAPED_SLASHES));
        $signature = hash_hmac('sha256', $headerSegment.'.'.$payloadSegment, self::secret(), true);

        return $headerSegment.'.'.$payloadSegment.'.'.self::base64UrlEncode($signature);
    }

    public static function decode(string $token): ?array
    {
        $segments = explode('.', $token);

        if (count($segments) !== 3) {
            return null;
        }

        [$headerSegment, $payloadSegment, $signatureSegment] = $segments;
        $expectedSignature = self::base64UrlEncode(
            hash_hmac('sha256', $headerSegment.'.'.$payloadSegment, self::secret(), true)
        );

        if (!hash_equals($expectedSignature, $signatureSegment)) {
            return null;
        }

        $payload = json_decode(self::base64UrlDecode($payloadSegment), true);

        if (!is_array($payload)) {
            return null;
        }

        if (isset($payload['exp']) && time() >= (int) $payload['exp']) {
            return null;
        }

        return $payload;
    }

    private static function secret(): string
    {
        return (string) env('JWT_SECRET', 'secret_key_123');
    }

    private static function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $value): string
    {
        $remainder = strlen($value) % 4;
        if ($remainder > 0) {
            $value .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode(strtr($value, '-_', '+/')) ?: '';
    }
}