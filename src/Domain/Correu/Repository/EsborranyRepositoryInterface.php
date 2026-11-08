<?php

declare(strict_types=1);

namespace App\Domain\Correu\Repository;

use App\Domain\Correu\Entity\Esborrany;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;

interface EsborranyRepositoryInterface
{
    /**
     * Guarda un borrador nuevo o actualiza uno existente.
     */
    public function guardar(Esborrany $esborrany): IdentificadorMissatge;

    /**
     * @return list<Esborrany>
     */
    public function llistar(): array;

    public function obtenir(
        IdentificadorMissatge $id,
    ): ?Esborrany;

    public function eliminar(
        IdentificadorMissatge $id,
    ): void;
}
