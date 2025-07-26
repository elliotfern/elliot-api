<?php

namespace App\Domain\Repository;

use App\Domain\Entity\Grup;

interface GrupRepositoryInterface
{
    public function save(Grup $grup): void;

    public function findById(string $id): ?Grup;

    /**
     * @return Grup[]
     */
    public function findAll(): array;

    public function remove(Grup $grup): void;
}
