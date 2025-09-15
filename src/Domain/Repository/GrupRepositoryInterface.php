<?php

namespace Domain\Repository;

use Domain\Entity\Grup;

interface GrupRepositoryInterface
{

    /**
     * @return Grup[]
     */

    public function findByPersonaId(string $personaId): array;

    public function findById(string $id): ?Grup;

    /**
     * @param string[] $ids
     * @return Grup[]  // mismo orden no garantizado
     */
    public function findByIds(array $ids): array;
}
