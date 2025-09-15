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

        // --- IDs directos
        $genereId = $persona->getSexeId();
        $paisAutorId = $persona->getPaisAutorId();
        $ciutatNaixementId = $persona->getCiutatNaixementId();
        $ciutatDefuncioId = $persona->getCiutatDefuncioId();
        $imgId = $persona->getImgId();

        // --- Resolver nombres auxiliares
        $genere = $genereId !== null
            ? $this->genderRepository->findNameById($genereId)
            : null;

        $paisAutor = $paisAutorId !== null
            ? $this->countryRepository->findNameById($paisAutorId)
            : null;

        $ciutatNaixement = $ciutatNaixementId !== null
            ? $this->cityRepository->findNameById($ciutatNaixementId)
            : null;

        $ciutatDefuncio = $ciutatDefuncioId !== null
            ? $this->cityRepository->findNameById($ciutatDefuncioId)
            : null;

        $img = $imgId !== null
            ? $this->imageRepository->findNameById($imgId)
            : null;

        // --- Resolver grupos
        $grups = array_map(
            fn($grup) => [
                'id' => (string) $grup->getId(),
                'nom' => $grup->getNomCa()
            ],
            $persona->getGrups()
        );

        return new PersonaDetailDto(
            id: (string) $persona->getId(),
            nom: $persona->getNom(),
            cognoms: $persona->getCognoms(),
            slug: $persona->getSlug()->value(),

            genere: $genere,
            genereId: $genereId,

            anyNaixement: $persona->getAnyNaixement(),
            mesNaixement: $persona->getMesNaixement(),
            diaNaixement: $persona->getDiaNaixement(),
            anyDefuncio: $persona->getAnyDefuncio(),
            mesDefuncio: $persona->getMesDefuncio(),
            diaDefuncio: $persona->getDiaDefuncio(),

            paisAutor: $paisAutor,
            paisAutorId: $paisAutorId,

            ciutatNaixement: $ciutatNaixement,
            ciutatNaixementId: $ciutatNaixementId,
            ciutatDefuncio: $ciutatDefuncio,
            ciutatDefuncioId: $ciutatDefuncioId,

            img: $img,
            imgId: $imgId,

            web: $persona->getWeb(),
            descripcio: $persona->getDescripcio(),

            grups: $grups,

            dateCreated: $persona->getDateCreated()->format('Y-m-d'),
            dateModified: $persona->getDateModified()?->format('Y-m-d'),
        );
    }
}
