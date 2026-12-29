<?php

declare(strict_types=1);

namespace App\Application\Persona\ReadModel;

use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Pais\Entity\Pais;
use App\Domain\Persona\Entity\Persona;
use App\Domain\Persona\Entity\PersonaGrup;

final readonly class PersonaDetallada
{
    /**
     * @param list<PersonaGrup> $grups
     */
    public function __construct(
        public Persona $persona,
        public ?Imatge $imatge,
        public ?Pais $paisAutor,
        public ?Ciutat $ciutatNaixement,
        public ?Pais $paisNaixement,
        public ?Ciutat $ciutatDefuncio,
        public ?Pais $paisDefuncio,
        public array $grups,
    ) {}
}
