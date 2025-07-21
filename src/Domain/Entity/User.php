<?php

namespace Domain\Entity;

use Domain\ValueObject\UserId;
use Domain\ValueObject\Email;
use Domain\ValueObject\UserType;

class User
{
    public function __construct(
        private UserId $id,
        private string $firstName,
        private string $lastName,
        private Email $email,
        private string $passwordHash,
        private \DateTimeImmutable $createdAt,
        private UserType $type,
        private ?int $avatar,
    ) {}

    public function getId(): UserId
    {
        return $this->id;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getFullName(): string
    {
        return "{$this->firstName} {$this->lastName}";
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

    public function getAvatar(): ?int
    {
        return $this->avatar;
    }

    public function checkPassword(string $plain): bool
    {
        return password_verify($plain, $this->passwordHash);
    }

    public static function create(
        string $firstName,
        string $lastName,
        Email $email,
        string $plainPassword,
        UserType $type,
        int $avatar
    ): self {
        return new self(
            UserId::generate(),
            $firstName,
            $lastName,
            $email,
            password_hash($plainPassword, PASSWORD_DEFAULT),
            new \DateTimeImmutable(),
            $type,
            $avatar
        );
    }

    public function changeName(string $firstName, string $lastName): void
    {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    public function changeEmail(Email $email): void
    {
        $this->email = $email;
    }

    public function changePasswordHash(string $newHash): void
    {
        $this->passwordHash = $newHash;
    }

    public function changePassword(string $plainPassword): void
    {
        $this->passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);
    }

    public function changeType(UserType $type): void
    {
        $this->type = $type;
    }

    public function changeAvatar(int $avatar): void
    {
        $this->avatar = $avatar;
    }
}
