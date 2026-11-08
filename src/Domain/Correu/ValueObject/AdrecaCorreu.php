<?php

declare(strict_types=1);

namespace App\Domain\Correu\ValueObject;

final readonly class AdrecaCorreu
{
    public function __construct(
        public string $email,
        public ?string $nom = null,
    ) {
        if (
            filter_var($this->email, FILTER_VALIDATE_EMAIL) === false
        ) {
            throw new \InvalidArgumentException(
                'La dirección de correo electrónico no es válida.'
            );
        }
    }

    public function equals(self $other): bool
    {
        return strtolower($this->email)
            === strtolower($other->email);
    }

    public function __toString(): string
    {
        return $this->email;
    }
}
