<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use Symfony\Component\Security\Core\User\UserInterface;

final readonly class JwtUser implements UserInterface
{
    public function __construct(
        private string $userId,
        private string $role,
    ) {}

    public function getUserIdentifier(): string
    {
        return $this->userId;
    }

    public function getRoles(): array
    {
        return $this->role === 'admin'
            ? ['ROLE_ADMIN']
            : ['ROLE_USER'];
    }

    public function eraseCredentials(): void {}
}
