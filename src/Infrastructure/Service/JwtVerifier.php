<?php

// src/Infrastructure/Service/JwtVerifier.php
namespace Infrastructure\Service;

use Application\Service\JwtVerifierInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtVerifier implements JwtVerifierInterface
{
    public function verify(string $jwt): array
    {
        $key = $_ENV['TOKEN'] ?? throw new \RuntimeException('JWT key missing');

        $decoded = JWT::decode($jwt, new Key($key, 'HS256'));

        // Convierte el objeto stdClass a array
        return (array) $decoded;
    }
}
