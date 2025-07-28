<?php

namespace Domain\Repository;

use Domain\Entity\Grup;

interface GrupRepositoryInterface
{

    /**
     * @return Grup[]
     */

    public function findByPersonaId(string $personaId): array;
}
