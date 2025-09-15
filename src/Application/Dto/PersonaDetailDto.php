<?php

namespace Application\Dto;

class PersonaDetailDto
{
    public function __construct(
        public string $id,
        public string $nom,
        public ?string $cognoms,
        public string $slug,

        // Genere
        public ?string $genere,
        public ?int $genereId,

        // Dates
        public ?int $anyNaixement,
        public ?int $mesNaixement,
        public ?int $diaNaixement,
        public ?int $anyDefuncio,
        public ?int $mesDefuncio,
        public ?int $diaDefuncio,

        // País
        public ?string $paisAutor,
        public ?int $paisAutorId,

        // Ciutats
        public ?string $ciutatNaixement,
        public ?int $ciutatNaixementId,
        public ?string $ciutatDefuncio,
        public ?int $ciutatDefuncioId,

        // Imatge
        public ?string $img,
        public ?int $imgId,

        // Altres
        public ?string $web,
        public ?string $descripcio,

        /** @var array<int, array{id: string, nom: string}> */
        public array $grups,

        public string $dateCreated,
        public ?string $dateModified,
    ) {}
}
