<?php

namespace App\Services;

use App\Models\User;
use Exception;
use Illuminate\Support\Str;

class JwtService
{
    /**
     * Secret key used for signing JWT tokens.
     */
    protected string $secret;

    /**
     * Create a new JwtService instance.
     */
    public function __construct()
    {
        $this->secret = (string) (config('app.key') ?: 'resto-qr-jwt-default-secret-key-123456');
    }

    /**
     * Generate a new JWT token for a user.
     *
     * @param  int  $ttlMinutes  Time to live in minutes (default 1 day = 1440 min)
     */
    public function generateToken(User $user, int $ttlMinutes = 1440): string
    {
        $header = [
            'typ' => 'JWT',
            'alg' => 'HS256',
        ];

        $now = time();
        $payload = [
            'iss' => (string) config('app.url', 'http://localhost'),
            'sub' => $user->id,
            'email' => $user->email,
            'role' => is_object($user->role) ? $user->role->value : (string) $user->role,
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + ($ttlMinutes * 60),
            'jti' => Str::random(16),
        ];

        $base64Header = $this->base64UrlEncode(json_encode($header, JSON_THROW_ON_ERROR));
        $base64Payload = $this->base64UrlEncode(json_encode($payload, JSON_THROW_ON_ERROR));

        $signature = hash_hmac('sha256', "{$base64Header}.{$base64Payload}", $this->secret, true);
        $base64Signature = $this->base64UrlEncode($signature);

        return "{$base64Header}.{$base64Payload}.{$base64Signature}";
    }

    /**
     * Validate and decode a JWT token.
     *
     * @return array<string, mixed>|null
     */
    public function validateToken(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        [$base64Header, $base64Payload, $base64Signature] = $parts;

        $expectedSignature = $this->base64UrlEncode(
            hash_hmac('sha256', "{$base64Header}.{$base64Payload}", $this->secret, true)
        );

        if (! hash_equals($expectedSignature, $base64Signature)) {
            return null;
        }

        try {
            $payloadJson = $this->base64UrlDecode($base64Payload);
            $payload = json_decode($payloadJson, true, 512, JSON_THROW_ON_ERROR);
        } catch (Exception) {
            return null;
        }

        $now = time();

        if (isset($payload['nbf']) && $payload['nbf'] > $now) {
            return null;
        }

        if (isset($payload['exp']) && $payload['exp'] < $now) {
            return null;
        }

        return $payload;
    }

    /**
     * Retrieve User instance from a valid JWT token.
     */
    public function getUserFromToken(string $token): ?User
    {
        $payload = $this->validateToken($token);
        if (! $payload || ! isset($payload['sub'])) {
            return null;
        }

        return User::find($payload['sub']);
    }

    /**
     * Base64URL encode string.
     */
    public function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Base64URL decode string.
     */
    public function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder !== 0) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return (string) base64_decode(strtr($data, '-_', '+/'));
    }
}
