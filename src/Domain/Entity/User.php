<?php

namespace Domain\Entity;

use Domain\ValueObject\UserId;
use Domain\ValueObject\Email;
use Domain\ValueObject\UserType;

class User
{
    public function __construct(
        private UserId $id,
        private string $name,
        private Email $email,
        private string $passwordHash,
        private \DateTimeImmutable $createdAt,
        private UserType $type
    ) {}

    public function getId(): UserId
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): Email
    {
        return $this->email;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getType(): UserType
    {
        return $this->type;
    }

    public function checkPassword(string $plain): bool
    {
        return password_verify($plain, $this->passwordHash);
    }

    public static function create(string $name, Email $email, string $plainPassword, UserType $type): self
    {
        return new self(
            UserId::generate(),
            $name,
            $email,
            password_hash($plainPassword, PASSWORD_DEFAULT),
            new \DateTimeImmutable(),
            $type
        );
    }
}
