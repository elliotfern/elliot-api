<?php

namespace Application\Dto;

class PersonaDetailDto
{
    /**
     * @param string[] $grups
     */
    public function __construct(
        public string $id,
        public string $nom,
        public ?string $cognoms,
        public string $slug,
        public ?string $genere,          // nombre del género, resuelto en el UseCase
        public ?int $anyNaixement,
        public ?int $mesNaixement,
        public ?int $diaNaixement,
        public ?int $anyDefuncio,
        public ?int $mesDefuncio,
        public ?int $diaDefuncio,
        public ?string $paisAutor,       // nombre del país, resuelto en el UseCase
        public ?string $ciutatNaixement, // nombre de ciudad
        public ?string $ciutatDefuncio,  // nombre de ciudad
        public ?string $img,             // nombre o path de imagen
        public ?string $web,
        public ?string $descripcio,
        public array $grups,             // nombres de grupos
        public string $dateCreated,
        public ?string $dateModified,
    ) {}
}
