<?php

namespace Application\Dto;

class UpdatePersonaRequestDto
{
    public string $id;
    public string $nom;
    public ?string $cognoms;
    public string $slug;
    public ?int $sexeId;
    public ?int $anyNaixement;
    public ?int $mesNaixement;
    public ?int $diaNaixement;
    public ?int $anyDefuncio;
    public ?int $mesDefuncio;
    public ?int $diaDefuncio;
    public ?int $paisAutorId;
    public ?int $ciutatNaixementId;
    public ?int $ciutatDefuncioId;
    public ?int $imgId;
    public ?string $web;
    public ?string $descripcio;

    /** @var string[] UUIDs de grups a asignar (reemplazo completo) */
    public array $grupIds;

    public function __construct(
        string $id,
        string $nom,
        ?string $cognoms,
        string $slug,
        ?int $sexeId,
        ?int $anyNaixement,
        ?int $mesNaixement,
        ?int $diaNaixement,
        ?int $anyDefuncio,
        ?int $mesDefuncio,
        ?int $diaDefuncio,
        ?int $paisAutorId,
        ?int $ciutatNaixementId,
        ?int $ciutatDefuncioId,
        ?int $imgId,
        ?string $web,
        ?string $descripcio,
        array $grupIds = []
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->cognoms = $cognoms;
        $this->slug = $slug;
        $this->sexeId = $sexeId;
        $this->anyNaixement = $anyNaixement;
        $this->mesNaixement = $mesNaixement;
        $this->diaNaixement = $diaNaixement;
        $this->anyDefuncio = $anyDefuncio;
        $this->mesDefuncio = $mesDefuncio;
        $this->diaDefuncio = $diaDefuncio;
        $this->paisAutorId = $paisAutorId;
        $this->ciutatNaixementId = $ciutatNaixementId;
        $this->ciutatDefuncioId = $ciutatDefuncioId;
        $this->imgId = $imgId;
        $this->web = $web;
        $this->descripcio = $descripcio;
        $this->grupIds = $grupIds;
    }
}
