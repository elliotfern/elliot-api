<?php

namespace App\Domain\ValueObject;

use InvalidArgumentException;

final class Slug
{
    private string $value;

    public function __construct(string $value)
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value);
        $value = trim($value, '-');

        if (empty($value)) {
            throw new InvalidArgumentException("Slug cannot be empty");
        }

        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
