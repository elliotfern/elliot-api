<?php

namespace App\Domain\ValueObject;

use Ramsey\Uuid\Uuid;
use InvalidArgumentException;

final class PersonaId
{
    private string $value;

    public function __construct(?string $value = null)
    {
        if ($value === null) {
            // Genera un UUID v7
            $this->value = Uuid::uuid7()->toString();
        } elseif (!Uuid::isValid($value)) {
            throw new InvalidArgumentException("Invalid UUID format");
        } else {
            $this->value = $value;
        }
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(PersonaId $other): bool
    {
        return $this->value === $other->value();
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
