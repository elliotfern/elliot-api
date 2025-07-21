<?php

namespace Infrastructure\Helper;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtHelper
{
    private static function getSecret(?string $secret): string
    {
        return $secret ?? $_ENV['TOKEN'] ?? getenv('TOKEN') ?? throw new \RuntimeException('JWT secret not found');
    }

    public static function generateJwt(array $payload, ?string $secret = null): string
    {
        $secret = self::getSecret($secret);
        return JWT::encode($payload, $secret, 'HS256');
    }

    public static function verifyJwt(string $jwt, ?string $secret = null): bool
    {
        try {
            $secret = self::getSecret($secret);
            JWT::decode($jwt, new Key($secret, 'HS256'));
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function decodeJwt(string $jwt, ?string $secret = null): ?array
    {
        try {
            $secret = self::getSecret($secret);
            $decoded = JWT::decode($jwt, new Key($secret, 'HS256'));
            return (array) $decoded;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
