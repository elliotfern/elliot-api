<?php

namespace App\Domain\Entity;

use App\Domain\ValueObject\PersonaId;
use App\Domain\ValueObject\Slug;
use DateTimeImmutable;

class Persona
{
    private PersonaId $id;
    private string $nom;
    private ?string $cognoms;
    private Slug $slug;
    private ?int $sexe;
    private ?int $moviment;
    private ?int $anyNaixement;
    private ?int $mesNaixement;
    private ?int $diaNaixement;
    private ?int $anyDefuncio;
    private ?int $mesDefuncio;
    private ?int $diaDefuncio;
    private ?string $paisAutor;
    private ?string $ciutatNaixement;
    private ?string $ciutatDefuncio;
    private ?string $img;
    private ?string $web;
    private ?string $descripcio;
    private ?string $descripcioCast;
    private ?string $descripcioEng;
    private ?string $descripcioIt;
    private bool $visibilitat;
    private DateTimeImmutable $dateCreated;
    private ?DateTimeImmutable $dateModified;

    /** @var Grup[] */
    private array $grups = [];

    public function __construct(
        ?PersonaId $id,
        string $nom,
        ?string $cognoms,
        Slug $slug,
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
        ?string $descripcioIt = null,
        ?DateTimeImmutable $dateCreated = null
    ) {
        $this->id = $id ?? new PersonaId();
        $this->nom = $nom;
        $this->cognoms = $cognoms;
        $this->slug = $slug;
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
        $this->visibilitat = $visibilitat;
        $this->dateCreated = $dateCreated ?? new DateTimeImmutable();
        $this->dateModified = null;
    }

    // ----------- GETTERS ----------- //
    public function getId(): PersonaId
    {
        return $this->id;
    }
    public function getNom(): string
    {
        return $this->nom;
    }
    public function getCognoms(): ?string
    {
        return $this->cognoms;
    }
    public function getSlug(): Slug
    {
        return $this->slug;
    }
    public function getSexe(): ?int
    {
        return $this->sexe;
    }
    public function getMoviment(): ?int
    {
        return $this->moviment;
    }
    public function getAnyNaixement(): ?int
    {
        return $this->anyNaixement;
    }
    public function getMesNaixement(): ?int
    {
        return $this->mesNaixement;
    }
    public function getDiaNaixement(): ?int
    {
        return $this->diaNaixement;
    }
    public function getAnyDefuncio(): ?int
    {
        return $this->anyDefuncio;
    }
    public function getMesDefuncio(): ?int
    {
        return $this->mesDefuncio;
    }
    public function getDiaDefuncio(): ?int
    {
        return $this->diaDefuncio;
    }
    public function getPaisAutor(): ?string
    {
        return $this->paisAutor;
    }
    public function getCiutatNaixement(): ?string
    {
        return $this->ciutatNaixement;
    }
    public function getCiutatDefuncio(): ?string
    {
        return $this->ciutatDefuncio;
    }
    public function getImg(): ?string
    {
        return $this->img;
    }
    public function getWeb(): ?string
    {
        return $this->web;
    }
    public function getDescripcio(): ?string
    {
        return $this->descripcio;
    }
    public function getDescripcioCast(): ?string
    {
        return $this->descripcioCast;
    }
    public function getDescripcioEng(): ?string
    {
        return $this->descripcioEng;
    }
    public function getDescripcioIt(): ?string
    {
        return $this->descripcioIt;
    }
    public function isVisible(): bool
    {
        return $this->visibilitat;
    }
    public function getDateCreated(): DateTimeImmutable
    {
        return $this->dateCreated;
    }
    public function getDateModified(): ?DateTimeImmutable
    {
        return $this->dateModified;
    }

    /** @return Grup[] */
    public function getGrups(): array
    {
        return $this->grups;
    }

    // ----------- LÓGICA DE NEGOCIO ----------- //
    public function assignGrup(Grup $grup): void
    {
        foreach ($this->grups as $g) {
            if ($g->getId() === $grup->getId()) {
                return; // ya existe
            }
        }
        $this->grups[] = $grup;
        $this->touch();
    }

    public function removeGrup(string $grupId): void
    {
        $this->grups = array_filter(
            $this->grups,
            fn(Grup $g) => $g->getId() !== $grupId
        );
        $this->touch();
    }

    private function touch(): void
    {
        $this->dateModified = new DateTimeImmutable();
    }
}
