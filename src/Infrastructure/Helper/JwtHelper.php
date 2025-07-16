<?php

// src/Infrastructure/Helper/JwtHelper.php
namespace Infrastructure\Helper;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtHelper
{
    public static function generateJwt(array $payload, string $secret): string
    {
        return JWT::encode($payload, $secret, 'HS256');
    }

    public static function verifyJwt(string $jwt, string $secret): bool
    {
        try {
            JWT::decode($jwt, new Key($secret, 'HS256'));
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function decodeJwt(string $jwt, string $secret): ?array
    {
        try {
            $decoded = JWT::decode($jwt, new Key($secret, 'HS256'));
            return (array) $decoded;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
