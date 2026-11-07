<?php

declare(strict_types=1);

namespace App\Application\Usuari\UseCase;

use App\Application\Security\TokenService;

final class MeUsuariUseCase
{
    public function __construct(
        private readonly TokenService $tokenService,
    ) {}

    /**
     * @return array{
     *     authenticated: true,
     *     user: array{
     *         id: mixed,
     *         email: mixed,
     *         full_name: mixed,
     *         role: mixed
     *     }
     * }
     */
    public function execute(string $token): array
    {
        if ($token === '') {
            throw new \RuntimeException('Missing token');
        }

        $payload = $this->tokenService->decode($token);

        return [
            'authenticated' => true,
            'user' => [
                'id' => $payload['user_id'] ?? null,
                'email' => $payload['email'] ?? null,
                'full_name' => $payload['full_name'] ?? null,
                'role' => $payload['user_type'] ?? $payload['role'] ?? null,
            ],
        ];
    }
}
