<?php

declare(strict_types=1);

namespace App\Application\Persona\UseCase;

use App\Domain\Persona\Entity\Persona;
use App\Domain\Persona\Repository\PersonaRepository;
use App\Domain\Persona\ValueObject\PersonaUuid;
use App\Domain\Shared\Exception\NotFoundException;

final class ObtenirPersonaUseCase
{
    public function __construct(
        private readonly PersonaRepository $personaRepository,
    ) {}

    public function execute(string $id): Persona
    {
        $personaId = PersonaUuid::fromString($id);

        $persona = $this->personaRepository->findById($personaId);

        if (null === $persona) {
            throw new NotFoundException('La persona indicada no existeix.');
        }

        return $persona;
    }
}
