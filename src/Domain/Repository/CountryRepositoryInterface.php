<?php

namespace Domain\Repository;

interface CountryRepositoryInterface
{
    public function findNameById(int $id): ?string;
}
