<?php

namespace Domain\ValueObject;

use Ramsey\Uuid\Uuid;
use InvalidArgumentException;

final class PaisId
{
    /** UUID v7 en formato RFC 4122 (texto) */
    private string $value;

    private function __construct(string $value)
    {
        if (!Uuid::isValid($value)) {
            throw new InvalidArgumentException("UUID invàlid: $value");
        }
        $this->value = $value;
    }

    public static function generate(): self
    {
        return new self(Uuid::uuid7()->toString());
    }

    public static function fromString(string $uuid): self
    {
        return new self($uuid);
    }

    /** Construye desde bytes (BINARY(16) de MySQL) */
    public static function fromBinary(string $bytes): self
    {
        return new self(Uuid::fromBytes($bytes)->toString());
    }

    public function toString(): string
    {
        return $this->value;
    }

    /** 16 bytes (para guardar en BINARY(16)) */
    public function toBinary(): string
    {
        $uuid = Uuid::fromString($this->value);
        $bytes = $uuid->getBytes();

        // Forzar a string explícito
        return (string) $bytes;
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
