<?php

declare(strict_types=1);

namespace App\Domain\Correu\ValueObject;

final readonly class IdentificadorMissatge
{
    public function __construct(
        public int $uid,
        public int $uidValidity,
    ) {
        if ($this->uid <= 0 || $this->uidValidity <= 0) {
            throw new \InvalidArgumentException(
                'El UID y el UIDVALIDITY deben ser mayores que cero.'
            );
        }
    }

    public function equals(self $other): bool
    {
        return $this->uid === $other->uid
            && $this->uidValidity === $other->uidValidity;
    }
}
