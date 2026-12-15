<?php

declare(strict_types=1);

namespace App\Domain\Imatge\Repository;

use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\ValueObject\ImatgeId;

interface ImatgeRepository
{
    public function create(Imatge $imatge): void;

    public function update(Imatge $imatge): void;

    public function delete(ImatgeId $id): void;

    public function findById(ImatgeId $id): ?Imatge;

    /**
     * @return list<Imatge>
     */
    public function findAllPaginated(int $limit, int $offset): array;

    public function countAll(): int;
}
