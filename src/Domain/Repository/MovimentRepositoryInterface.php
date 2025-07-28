<?php

namespace Domain\Repository;

use Domain\Entity\Moviment;

interface MovimentRepositoryInterface
{
    public function find(int $id): ?Moviment;
    public function findNameById(int $id): ?string;
}
