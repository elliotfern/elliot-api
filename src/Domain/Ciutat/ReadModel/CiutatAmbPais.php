<?php

declare(strict_types=1);

namespace App\Domain\Ciutat\ReadModel;

use App\Domain\Ciutat\Entity\Ciutat;

final readonly class CiutatAmbPais
{
    public function __construct(
        public Ciutat $ciutat,
        public string $pais,
    ) {}
}
