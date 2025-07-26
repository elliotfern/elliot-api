<?php

namespace Application\UseCase;

use Application\Dto\PersonaSummaryDto;
use Domain\Repository\PersonaRepositoryInterface;

class ListPersonesUseCase
{
    public function __construct(private PersonaRepositoryInterface $personaRepository) {}

    /**
     * @return PersonaSummaryDto[]
     */
    public function execute(): array
    {
        $persones = $this->personaRepository->findAll();

        return array_map(function ($persona) {
            $nomComplet = trim($persona->getNom() . ' ' . ($persona->getCognoms() ?? ''));
            $anys = $persona->getAnyNaixement() . ' - ' . ($persona->getAnyDefuncio() ?? '');
            $grups = array_map(fn($g) => $g->getNomCa(), $persona->getGrups());

            return new PersonaSummaryDto(
                (string) $persona->getId(),
                $nomComplet,
                $persona->getPaisAutor(),
                $grups,
                $anys
            );
        }, $persones);
    }
}
