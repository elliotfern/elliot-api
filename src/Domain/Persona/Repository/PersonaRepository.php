<?php

declare(strict_types=1);

namespace App\Domain\Persona\Repository;

use App\Domain\Persona\Entity\Persona;
use App\Domain\Persona\ValueObject\PersonaGrupId;
use App\Domain\Persona\ValueObject\PersonaUuid;

interface PersonaRepository
{
    public function create(Persona $persona): void;

    public function update(Persona $persona): void;

    public function delete(PersonaUuid $id): void;

    public function findById(PersonaUuid $id): ?Persona;

    public function findBySlug(string $slug): ?Persona;

    /**
     * @return list<Persona>
     */
    public function findAllPaginated(
        int $limit,
        int $offset,
        ?PersonaGrupId $grupId = null,
    ): array;

    public function countAll(?PersonaGrupId $grupId = null): int;
}
