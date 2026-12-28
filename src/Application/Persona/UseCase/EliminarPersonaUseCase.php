<?php

declare(strict_types=1);

namespace App\Application\Persona\UseCase;

use App\Domain\Persona\Repository\PersonaRepository;
use App\Domain\Persona\ValueObject\PersonaUuid;
use App\Domain\Shared\Exception\NotFoundException;

final readonly class EliminarPersonaUseCase
{
    public function __construct(
        private PersonaRepository $personaRepository,
    ) {}

    public function execute(string $id): void
    {
        $personaId = PersonaUuid::fromString($id);

        $persona = $this->personaRepository->findById($personaId);

        if (null === $persona) {
            throw new NotFoundException('La persona indicada no existeix.');
        }

        $this->personaRepository->delete($personaId);
    }
}
