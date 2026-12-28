<?php

declare(strict_types=1);

namespace App\Domain\Persona\Repository;

use App\Domain\Persona\Entity\PersonaGrup;
use App\Domain\Persona\ValueObject\PersonaGrupId;
use App\Domain\Persona\ValueObject\PersonaUuid;

interface PersonaGrupRepository
{
    /**
     * @return list<PersonaGrup>
     */
    public function findAll(): array;

    public function findById(PersonaGrupId $id): ?PersonaGrup;

    /**
     * @return list<PersonaGrup>
     */
    public function findByPersonaId(PersonaUuid $personaId): array;

    /**
     * @param list<PersonaUuid> $personaIds
     *
     * @return array<string, list<PersonaGrup>>
     */
    public function findByPersonaIds(array $personaIds): array;

    /**
     * @param list<PersonaGrupId> $grupIds
     */
    public function existsAll(array $grupIds): bool;

    /**
     * Reemplaça totes les relacions de grup d'una persona.
     *
     * @param list<PersonaGrupId> $grupIds
     */
    public function replaceForPersona(
        PersonaUuid $personaId,
        array $grupIds,
    ): void;
}
