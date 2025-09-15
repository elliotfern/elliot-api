<?php

namespace Application\UseCase;

use Application\Dto\PersonaDetailDto;
use Domain\Repository\PersonaRepositoryInterface;
use Domain\Repository\CountryRepositoryInterface;
use Domain\Repository\CityRepositoryInterface;
use Domain\Repository\GenderRepositoryInterface;
use Domain\Repository\ImageRepositoryInterface;
use Domain\Repository\GrupRepositoryInterface;

class GetPersonaDetailUseCase
{
    public function __construct(
        private PersonaRepositoryInterface $personaRepository,
        private CountryRepositoryInterface $countryRepository,
        private CityRepositoryInterface $cityRepository,
        private GenderRepositoryInterface $genderRepository,
        private ImageRepositoryInterface $imageRepository,
        private GrupRepositoryInterface $grupRepository
    ) {}

    public function execute(string $slug): ?PersonaDetailDto
    {
        $persona = $this->personaRepository->findBySlug($slug);
        if (!$persona) {
            return null;
        }

        // --- Resolver nombres auxiliares a partir de los IDs ---
        $genere = $persona->getSexeId() !== null
            ? $this->genderRepository->findNameById($persona->getSexeId())
            : null;

        $paisAutor = $persona->getPaisAutorId() !== null
            ? $this->countryRepository->findNameById($persona->getPaisAutorId())
            : null;

        $ciutatNaixement = $persona->getCiutatNaixementId() !== null
            ? $this->cityRepository->findNameById($persona->getCiutatNaixementId())
            : null;

        $ciutatDefuncio = $persona->getCiutatDefuncioId() !== null
            ? $this->cityRepository->findNameById($persona->getCiutatDefuncioId())
            : null;

        $img = $persona->getImgId() !== null
            ? $this->imageRepository->findNameById($persona->getImgId())
            : null;

        // --- Resolver grupos (desde el dominio) ---
        $grups = array_map(
            fn($grup) => $grup->getNomCa(),
            $persona->getGrups()
        );

        return new PersonaDetailDto(
            id: (string) $persona->getId(),
            nom: $persona->getNom(),
            cognoms: $persona->getCognoms(),
            slug: $persona->getSlug()->value(),
            genere: $genere,
            anyNaixement: $persona->getAnyNaixement(),
            mesNaixement: $persona->getMesNaixement(),
            diaNaixement: $persona->getDiaNaixement(),
            anyDefuncio: $persona->getAnyDefuncio(),
            mesDefuncio: $persona->getMesDefuncio(),
            diaDefuncio: $persona->getDiaDefuncio(),
            paisAutor: $paisAutor,
            ciutatNaixement: $ciutatNaixement,
            ciutatDefuncio: $ciutatDefuncio,
            img: $img,
            web: $persona->getWeb(),
            descripcio: $persona->getDescripcio(),
            grups: $grups,
            dateCreated: $persona->getDateCreated()->format('Y-m-d'),
            dateModified: $persona->getDateModified()?->format('Y-m-d'),
        );
    }
}
