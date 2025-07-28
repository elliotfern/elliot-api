<?php

namespace Domain\Repository;

use Domain\Entity\Grup;

interface GrupRepositoryInterface
{
    public function save(Grup $grup): void;

    public function findById(string $id): ?Grup;

    /**
     * @return Grup[]
     */
    public function findAll(): array;

    public function remove(Grup $grup): void;
    public function findByPersonaId(string $personaId): array;
}
