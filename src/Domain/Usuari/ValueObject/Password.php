<?php

declare(strict_types=1);

namespace App\Domain\Usuari\ValueObject;

final readonly class Password
{
    public function __construct(
        private string $hash,
    ) {
        if ('' === $hash) {
            throw new \InvalidArgumentException('Password hash cannot be empty');
        }
    }

    public static function fromHash(string $hash): self
    {
        return new self($hash);
    }

    public function hash(): string
    {
        return $this->hash;
    }
}
