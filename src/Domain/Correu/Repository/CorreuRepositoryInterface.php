<?php

declare(strict_types=1);

namespace App\Domain\Correu\Repository;

use App\Domain\Correu\Entity\Carpeta;
use App\Domain\Correu\Entity\Missatge;
use App\Domain\Correu\ValueObject\Paginacio;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;
use App\Domain\Correu\ValueObject\ContingutAdjunt;
use App\Domain\Correu\ValueObject\ResultatLlistarMissatges;

interface CorreuRepositoryInterface
{
    /**
     * @return list<Carpeta>
     */
    public function llistarCarpetes(): array;

    /**
     * @return ResultatLlistarMissatges
     */
    public function llistarMissatges(
        string $carpeta,
        Paginacio $paginacio,
    ): ResultatLlistarMissatges;

    public function obtenirMissatge(
        string $carpeta,
        IdentificadorMissatge $id,
    ): ?Missatge;

    public function marcarComLlegit(
        string $carpeta,
        IdentificadorMissatge $id,
        bool $llegit,
    ): void;

    public function marcarComDestacat(
        string $carpeta,
        IdentificadorMissatge $id,
        bool $destacat,
    ): void;

    public function moureMissatge(
        string $carpetaOrigen,
        string $carpetaDesti,
        IdentificadorMissatge $id,
    ): IdentificadorMissatge;

    public function eliminarMissatge(
        string $carpeta,
        IdentificadorMissatge $id,
    ): void;

    public function eliminarMissatgeDefinitivament(
        string $carpeta,
        IdentificadorMissatge $id,
    ): void;

    public function obtenirAdjunt(
        string $carpeta,
        IdentificadorMissatge $id,
        string $identificadorAdjunt,
        bool $inline = false,
    ): ?ContingutAdjunt;
}
