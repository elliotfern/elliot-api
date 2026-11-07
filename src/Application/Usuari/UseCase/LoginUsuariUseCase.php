<?php

declare(strict_types=1);

namespace App\Application\Usuari\UseCase;

use App\Application\Security\PasswordHasher;
use App\Application\Security\TokenService;
use App\Domain\Usuari\Repository\UsuariRepository;
use App\Domain\Usuari\ValueObject\Email;

final class LoginUsuariUseCase
{
    public function __construct(
        private readonly UsuariRepository $repository,
        private readonly PasswordHasher $passwordHasher,
        private readonly TokenService $tokenService,
    ) {}

    /**
     * @return array{
     *     token: string,
     *     user: array{
     *         id: string,
     *         email: string,
     *         full_name: string,
     *         role: string
     *     }
     * }
     */
    public function execute(string $email, string $password): array
    {
        $usuari = $this->repository->findByEmail(
            new Email($email)
        );

        if ($usuari === null) {
            throw new \RuntimeException('User not found');
        }

        if (!$usuari->isActive() || $usuari->isDeleted()) {
            throw new \RuntimeException('User inactive or deleted');
        }

        if (!$this->passwordHasher->verify(
            $password,
            $usuari->password()->hash()
        )) {
            throw new \RuntimeException('Invalid credentials');
        }

        $now = time();

        $fullName = $usuari->nom() . ' ' . $usuari->cognom();

        $payload = [
            'user_id' => $usuari->id()->toString(),
            'email' => $usuari->email()->value(),
            'full_name' => $fullName,
            'role' => $usuari->role()->value,
            'iat' => $now,
            'exp' => $now + 604800,
        ];

        $token = $this->tokenService->encode($payload);

        return [
            'token' => $token,
            'user' => [
                'id' => $usuari->id()->toString(),
                'email' => $usuari->email()->value(),
                'full_name' => $fullName,
                'role' => $usuari->role()->value,
            ],
        ];
    }
}
