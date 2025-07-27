<?php

namespace Application\UseCase;

use Application\Dto\PersonaSummaryDto;
use Domain\Repository\PersonaRepositoryInterface;
use Domain\Repository\CountryRepositoryInterface;

class ListPersonesUseCase
{
    public function __construct(private PersonaRepositoryInterface $personaRepository, private CountryRepositoryInterface $countryRepository) {}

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
            $slug = (string) $persona->getSlug();

            // --- Obtener nombre del país ---
            $paisAutor = null;
            if ($persona->getPaisAutor()) {
                $paisAutor = $this->countryRepository->findNameById((int) $persona->getPaisAutor());
            }

            return new PersonaSummaryDto(
                (string) $persona->getId(),
                $nomComplet,
                $paisAutor,
                $grups,
                $anys,
                $slug
            );
        }, $persones);
    }
}
