<?php

namespace App\Application\UseCase;

use App\Application\Dto\PersonaDetailDto;
use App\Domain\Repository\PersonaRepositoryInterface;
use App\Domain\ValueObject\PersonaId;

class GetPersonaUseCase
{
    public function __construct(private PersonaRepositoryInterface $personaRepository) {}

    public function execute(string $personaId): ?PersonaDetailDto
    {
        $persona = $this->personaRepository->findById(new PersonaId($personaId));

        if (!$persona) {
            return null;
        }

        $grups = array_map(fn($g) => $g->getNomCa(), $persona->getGrups());

        return new PersonaDetailDto(
            (string) $persona->getId(),
            $persona->getNom(),
            $persona->getCognoms(),
            $persona->getSlug()->value(),
            $persona->getSexe(),
            $persona->getMoviment(),
            $persona->getAnyNaixement(),
            $persona->getMesNaixement(),
            $persona->getDiaNaixement(),
            $persona->getAnyDefuncio(),
            $persona->getMesDefuncio(),
            $persona->getDiaDefuncio(),
            $persona->getPaisAutor(),
            $persona->getCiutatNaixement(),
            $persona->getCiutatDefuncio(),
            $persona->getImg(),
            $persona->getWeb(),
            $persona->getDescripcio(),
            $persona->getDescripcioCast(),
            $persona->getDescripcioEng(),
            $persona->getDescripcioIt(),
            $persona->isVisible(),
            $grups
        );
    }
}
