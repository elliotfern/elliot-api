<?php

declare(strict_types=1);

namespace App\Domain\Correu\ValueObject;

use App\Domain\Correu\Entity\Missatge;

final readonly class ResultatLlistarMissatges
{
    /**
     * @param list<Missatge> $missatges
     */
    public function __construct(
        public array $missatges,
        public bool $teMes,
    ) {}
}
