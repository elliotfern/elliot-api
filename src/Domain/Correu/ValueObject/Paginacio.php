<?php

declare(strict_types=1);

namespace App\Domain\Correu\ValueObject;

final readonly class Paginacio
{
    public function __construct(
        public int $limit = 50,
        public int $offset = 0,
    ) {
        if ($this->limit < 1 || $this->limit > 200) {
            throw new \InvalidArgumentException(
                'El límite debe estar entre 1 y 200.'
            );
        }

        if ($this->offset < 0) {
            throw new \InvalidArgumentException(
                'El desplazamiento no puede ser negativo.'
            );
        }
    }
}
