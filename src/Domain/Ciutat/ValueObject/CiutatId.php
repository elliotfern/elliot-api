<?php

declare(strict_types=1);

namespace App\Domain\Ciutat\ValueObject;

use App\Domain\Shared\Uuid;

final readonly class CiutatId
{
    public function __construct(
        private string $value
    ) {
        if (strlen($value) !== 16) {
            throw new \InvalidArgumentException('Invalid binary UUID');
        }
    }

    public static function fromString(string $uuid): self
    {
        return new self(
            Uuid::toBinary($uuid)
        );
    }

    public function value(): string
    {
        return $this->value;
    }

    public function toString(): string
    {
        return Uuid::toString($this->value);
    }
}
