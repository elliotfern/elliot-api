<?php

namespace Application\Dto;

class PersonaDetailDto
{
    public function __construct(
        public string $id,
        public string $nom,
        public ?string $cognoms,
        public string $slug,
        public ?string $genere,          // en lugar de int $sexe
        public ?string $moviment,        // en lugar de int $moviment
        public ?int $anyNaixement,
        public ?int $mesNaixement,
        public ?int $diaNaixement,
        public ?int $anyDefuncio,
        public ?int $mesDefuncio,
        public ?int $diaDefuncio,
        public ?string $paisAutor,
        public ?string $ciutatNaixement,
        public ?string $ciutatDefuncio,
        public ?string $img,
        public ?string $web,
        public ?string $descripcio,
        public ?string $descripcioCast,
        public ?string $descripcioEng,
        public ?string $descripcioIt,
        public bool $visibilitat,
        /** @var string[] */
        public array $grups,
        public string $dateCreated,
        public ?string $dateModified,
    ) {}
}
