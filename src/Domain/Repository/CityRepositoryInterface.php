<?php

namespace Domain\Repository;

use Domain\Entity\City;

interface CityRepositoryInterface
{
    public function find(int $id): ?City;
    public function findNameById(int $id): ?string;
}
