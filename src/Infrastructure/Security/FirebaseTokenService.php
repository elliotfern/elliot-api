<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Application\Security\TokenService;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

final class FirebaseTokenService implements TokenService
{
    private const ALGORITHM = 'HS256';

    public function __construct(
        private readonly string $secret
    ) {
        if ($this->secret === '') {
            throw new \InvalidArgumentException(
                'El secret JWT no pot estar buit.'
            );
        }
    }

    public function encode(array $payload): string
    {
        return JWT::encode(
            $payload,
            $this->secret,
            self::ALGORITHM
        );
    }

    public function decode(string $token): array
    {
        $decoded = JWT::decode(
            $token,
            new Key($this->secret, self::ALGORITHM)
        );

        return (array) $decoded;
    }
}
