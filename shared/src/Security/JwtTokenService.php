<?php

namespace CoreBank\Shared\Security;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtTokenService
{
    private string $secret;
    private string $algo;
    private int $ttlSeconds;

    public function __construct(string $secret, string $algo = 'HS256', int $ttlSeconds = 3600)
    {
        $this->secret = $secret;
        $this->algo = $algo;
        $this->ttlSeconds = $ttlSeconds;
    }

    public function generateToken(array $claims): string
    {
        $now = time();
        $payload = array_merge($claims, [
            'iat' => $now,
            'exp' => $now + $this->ttlSeconds,
        ]);

        return JWT::encode($payload, $this->secret, $this->algo);
    }

    public function verifyToken(string $token): ?array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secret, $this->algo));
            return (array) $decoded;
        } catch (\Throwable $e) {
            return null;
        }
    }
}

