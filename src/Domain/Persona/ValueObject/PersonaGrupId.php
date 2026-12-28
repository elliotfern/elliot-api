<?php

declare(strict_types=1);

namespace App\Domain\Persona\ValueObject;

use App\Domain\Shared\Uuid;

final class PersonaGrupId
{
    private function __construct(
        private readonly string $value,
    ) {}

    public static function fromString(string $value): self
    {
        Uuid::toBinary($value);

        return new self(strtolower($value));
    }

    public static function fromBytes(string $bytes): self
    {
        return new self(Uuid::toString($bytes));
    }

    public function toBytes(): string
    {
        return Uuid::toBinary($this->value);
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
