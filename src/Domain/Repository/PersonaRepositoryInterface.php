<?php

namespace Domain\Repository;

use Domain\Entity\Persona;

interface PersonaRepositoryInterface
{
    public function find(string $id): ?Persona;
    public function findById(string $id): ?Persona;
    public function findAll(): array;
    public function save(Persona $persona): void;
    public function remove(string $id): void;
}
