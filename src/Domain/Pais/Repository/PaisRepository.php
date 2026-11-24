<?php

declare(strict_types=1);

namespace App\Domain\Pais\Repository;

use App\Domain\Pais\Entity\Pais;
use App\Domain\Pais\ValueObject\PaisId;

interface PaisRepository
{
    public function create(Pais $pais): void;

    public function update(Pais $pais): void;

    public function delete(PaisId $id): void;

    public function findById(PaisId $id): ?Pais;

    /**
     * @return list<Pais>
     */
    public function findAll(): array;
}
