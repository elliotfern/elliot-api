<?php

namespace Domain\Repository;

use Domain\Entity\Image;

interface ImageRepositoryInterface
{
    public function find(int $id): ?Image;
    public function findNameById(int $id): ?string;
}
