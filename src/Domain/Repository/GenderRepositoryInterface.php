<?php

namespace Domain\Repository;

use Domain\Entity\Gender;

interface GenderRepositoryInterface
{
    public function find(int $id): ?Gender;
    public function findNameById(int $id): ?string;
}
