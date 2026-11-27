<?php

declare(strict_types=1);

namespace App\Domain\Ciutat\Repository;

use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Ciutat\ReadModel\CiutatAmbPais;
use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Pais\ValueObject\PaisId;

interface CiutatRepository
{
    public function create(Ciutat $ciutat): void;

    public function update(Ciutat $ciutat): void;

    public function delete(CiutatId $id): void;

    public function findById(CiutatId $id): ?Ciutat;

    /**
     * @return list<Ciutat>
     */
    public function findAll(): array;

    /**
     * Obtiene todas las ciudades pertenecientes a un país.
     *
     * @return list<Ciutat>
     */
    public function findByPaisId(PaisId $paisId): array;

    /**
     * @return list<CiutatAmbPais>
     */
    public function findAllAmbPais(): array;
}
