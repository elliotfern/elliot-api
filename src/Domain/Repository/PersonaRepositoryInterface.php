<?php

namespace Domain\Repository;

use Domain\Entity\Persona;

interface PersonaRepositoryInterface
{
    /** @return Persona[] */
    public function find(string $id): ?Persona;
    public function findAll(): array;
    public function save(Persona $persona): void;
    public function remove(string $id): void;
    public function findById(string $id): ?Persona;
    public function findBySlug(string $slug): ?Persona;
}
