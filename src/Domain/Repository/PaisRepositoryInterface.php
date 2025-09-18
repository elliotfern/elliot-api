<?php

namespace Domain\Repository;

use Domain\Entity\Pais;
use Domain\ValueObject\PaisId;

interface PaisRepositoryInterface
{
    public function add(Pais $pais): void;
    public function update(Pais $pais): void;
    public function delete(PaisId $id): void;

    public function findById(PaisId $id): ?Pais;

    /** @return Pais[] */
    public function listPaginated(?string $q, int $limit, int $offset): array;
    public function listAll(?string $q): array;

    public function countTotal(?string $q): int;
}
