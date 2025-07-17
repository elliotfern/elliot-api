<?php

namespace Domain\ValueObject;

enum UserType: int
{
    case ADMIN = 1;
    case USER = 2;

    public function value(): int
    {
        return $this->value;
    }
}
