<?php

namespace App\Domain\Repository;

use App\Domain\Entity\Persona;

interface PersonaRepositoryInterface
{
    public function find(string $id): ?Persona;
    public function findAll(): array;
    public function save(Persona $persona): void;
    public function remove(string $id): void;
}
