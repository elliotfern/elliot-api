<?php

namespace Application\UseCase;

use Application\Dto\PersonaDetailDto;
use Domain\Repository\PersonaRepositoryInterface;
use Domain\Repository\CountryRepositoryInterface;
use Domain\Repository\CityRepositoryInterface;
use Domain\Repository\GenderRepositoryInterface;
use Domain\Repository\ImageRepositoryInterface;
use Domain\Repository\MovimentRepositoryInterface;
use Domain\Repository\GrupRepositoryInterface;

class GetPersonaDetailUseCase
{
    public function __construct(
        private PersonaRepositoryInterface $personaRepository,
        private CountryRepositoryInterface $countryRepository,
        private CityRepositoryInterface $cityRepository,
        private GenderRepositoryInterface $genderRepository,
        private ImageRepositoryInterface $imageRepository,
        private MovimentRepositoryInterface $movimentRepository,
        private GrupRepositoryInterface $grupRepository
    ) {}

    public function execute(string $slug): ?PersonaDetailDto
    {
        $persona = $this->personaRepository->findBySlug($slug);
        if (!$persona) {
            return null;
        }

        // --- Resolver nombres auxiliares
        // Obtener el nombre del género a partir del id sexo
        $sexeId = $persona->getSexe();
        $genere = $sexeId !== null
            ? $this->genderRepository->findNameById($sexeId)
            : null;


        $paisAutor = $persona->getPaisAutor()
            ? $this->countryRepository->findNameById((int) $persona->getPaisAutor())
            : null;

        $ciutatNaixement = $persona->getCiutatNaixement()
            ? $this->cityRepository->findNameById((int) $persona->getCiutatNaixement())
            : null;

        $ciutatDefuncio = $persona->getCiutatDefuncio()
            ? $this->cityRepository->findNameById((int) $persona->getCiutatDefuncio())
            : null;

        $img = $persona->getImg()
            ? $this->imageRepository->findNameById((int) $persona->getImg())
            : null;

        $sexe = $persona->getSexe()
            ? $this->genderRepository->findNameById((int) $persona->getSexe())
            : null;

        $moviment = $persona->getMoviment()
            ? $this->movimentRepository->findNameById((int) $persona->getMoviment())
            : null;

        // --- Resolver grupos directamente desde la relación Doctrine
        $grups = array_map(
            fn($grup) => $grup->getNomCa(),
            $persona->getGrups() // Esto viene directamente del mapper Doctrine → dominio
        );

        return new PersonaDetailDto(
            id: (string) $persona->getId(),
            nom: $persona->getNom(),
            cognoms: $persona->getCognoms(),
            slug: $persona->getSlug()->value(),
            genere: $genere,            // NO sexe
            moviment: $moviment,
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
            descripcioCast: $persona->getDescripcioCast(),
            descripcioEng: $persona->getDescripcioEng(),
            descripcioIt: $persona->getDescripcioIt(),
            visibilitat: $persona->isVisible(),
            grups: $grups,
            dateCreated: $persona->getDateCreated()->format('Y-m-d'),
            dateModified: $persona->getDateModified()?->format('Y-m-d'),
        );
    }
}
