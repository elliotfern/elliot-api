<?php

declare(strict_types=1);

namespace App\Application\Security;

interface TokenService
{
    /**
     * @param array<string, mixed> $payload
     */
    public function encode(array $payload): string;

    /**
     * @return array<string, mixed>
     */
    public function decode(string $token): array;
}
