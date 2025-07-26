<?php

namespace App\Application\Dto;

class PersonaResponseDto
{
    public string $id;
    public string $nom;
    public ?string $cognoms;
    public string $slug;
    public bool $visibilitat;
    public ?string $paisAutor;
    public ?int $anyNaixement;
    public ?int $anyDefuncio;
    public array $grups;

    public function __construct(
        string $id,
        string $nom,
        ?string $cognoms,
        string $slug,
        bool $visibilitat,
        ?string $paisAutor,
        ?int $anyNaixement,
        ?int $anyDefuncio,
        array $grups
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->cognoms = $cognoms;
        $this->slug = $slug;
        $this->visibilitat = $visibilitat;
        $this->paisAutor = $paisAutor;
        $this->anyNaixement = $anyNaixement;
        $this->anyDefuncio = $anyDefuncio;
        $this->grups = $grups;
    }
}
