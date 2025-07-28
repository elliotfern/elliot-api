<?php

namespace Domain\Repository;

interface CountryRepositoryInterface
{
    public function findNameById(int $id): ?string;

    public function findById(int $id): ?string;
}
