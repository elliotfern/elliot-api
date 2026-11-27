<?php

declare(strict_types=1);

namespace App\Domain\Usuari\ValueObject;

use App\Domain\Shared\Uuid;

final readonly class UsuariImgId
{
    public function __construct(
        private string $value,
    ) {
        if (16 !== strlen($value)) {
            throw new \InvalidArgumentException('Invalid binary UUID');
        }
    }

    public static function fromString(string $uuid): self
    {
        return new self(Uuid::toBinary($uuid));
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
