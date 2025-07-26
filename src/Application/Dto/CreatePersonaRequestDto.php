<?php

namespace App\Application\Dto;

class CreatePersonaRequestDto
{
    public string $nom;
    public ?string $cognoms;
    public string $slug;
    public bool $visibilitat;
    public ?int $sexe;
    public ?int $moviment;
    public ?int $anyNaixement;
    public ?int $mesNaixement;
    public ?int $diaNaixement;
    public ?int $anyDefuncio;
    public ?int $mesDefuncio;
    public ?int $diaDefuncio;
    public ?string $paisAutor;
    public ?string $ciutatNaixement;
    public ?string $ciutatDefuncio;
    public ?string $img;
    public ?string $web;
    public ?string $descripcio;
    public ?string $descripcioCast;
    public ?string $descripcioEng;
    public ?string $descripcioIt;

    public function __construct(
        string $nom,
        ?string $cognoms,
        string $slug,
        bool $visibilitat,
        ?int $sexe = null,
        ?int $moviment = null,
        ?int $anyNaixement = null,
        ?int $mesNaixement = null,
        ?int $diaNaixement = null,
        ?int $anyDefuncio = null,
        ?int $mesDefuncio = null,
        ?int $diaDefuncio = null,
        ?string $paisAutor = null,
        ?string $ciutatNaixement = null,
        ?string $ciutatDefuncio = null,
        ?string $img = null,
        ?string $web = null,
        ?string $descripcio = null,
        ?string $descripcioCast = null,
        ?string $descripcioEng = null,
        ?string $descripcioIt = null
    ) {
        $this->nom = $nom;
        $this->cognoms = $cognoms;
        $this->slug = $slug;
        $this->visibilitat = $visibilitat;
        $this->sexe = $sexe;
        $this->moviment = $moviment;
        $this->anyNaixement = $anyNaixement;
        $this->mesNaixement = $mesNaixement;
        $this->diaNaixement = $diaNaixement;
        $this->anyDefuncio = $anyDefuncio;
        $this->mesDefuncio = $mesDefuncio;
        $this->diaDefuncio = $diaDefuncio;
        $this->paisAutor = $paisAutor;
        $this->ciutatNaixement = $ciutatNaixement;
        $this->ciutatDefuncio = $ciutatDefuncio;
        $this->img = $img;
        $this->web = $web;
        $this->descripcio = $descripcio;
        $this->descripcioCast = $descripcioCast;
        $this->descripcioEng = $descripcioEng;
        $this->descripcioIt = $descripcioIt;
    }
}
