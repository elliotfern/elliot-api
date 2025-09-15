<?php

namespace Application\UseCase;

use Application\Dto\PersonaSummaryDto;
use Domain\Repository\PersonaRepositoryInterface;
use Domain\Repository\CountryRepositoryInterface;

class ListPersonesUseCase
{
    public function __construct(
        private PersonaRepositoryInterface $personaRepository,
        private CountryRepositoryInterface $countryRepository
    ) {}

    /**
     * @return PersonaSummaryDto[]
     */
    public function execute(): array
    {
        $persones = $this->personaRepository->findAll();

        return array_map(function ($persona) {
            $nomComplet = trim($persona->getNom() . ' ' . ($persona->getCognoms() ?? ''));

            $anyNaix = $persona->getAnyNaixement();
            $anyDef = $persona->getAnyDefuncio();
            $anys = ($anyNaix || $anyDef) ? ($anyNaix ?? '') . '–' . ($anyDef ?? '') : '';

            $grups = array_map(fn($g) => $g->getNomCa(), $persona->getGrups());

            // Obtener el nombre del país a partir del ID
            $paisAutor = null;
            if ($persona->getPaisAutorId() !== null) {
                $paisAutor = $this->countryRepository->findNameById($persona->getPaisAutorId());
            }

            return new PersonaSummaryDto(
                (string) $persona->getId(),
                $nomComplet,
                $paisAutor,
                $grups,
                $anys,
                $persona->getSlug()->value()
            );
        }, $persones);
    }
}
