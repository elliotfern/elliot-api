<?php

namespace Domain\ValueObject;

use Ramsey\Uuid\Uuid;

class UserId
{
    public function __construct(private string $value)
    {
        if (!Uuid::isValid($value)) {
            throw new \InvalidArgumentException("Invalid UUID: $value");
        }
    }

    public static function generate(): self
    {
        return new self(Uuid::uuid7()->toString()); // Usa uuid7 si tienes ramsey/uuid ^4.7
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function value(): string
    {
        return $this->value;
    }
}
