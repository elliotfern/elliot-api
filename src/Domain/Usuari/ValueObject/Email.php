<?php

declare(strict_types=1);

namespace App\Domain\Usuari\ValueObject;

final readonly class Email
{
    private string $value;

    public function __construct(string $value)
    {
        $value = trim($value);

        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Email no vàlid');
        }

        $this->value = $value;
    }

    public static function fromString(string $email): self
    {
        return new self($email);
    }

    public function value(): string
    {
        return $this->value;
    }
}
