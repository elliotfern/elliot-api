<?php

namespace Domain\Entity;

use Domain\ValueObject\PersonaId;
use Domain\ValueObject\Slug;
use DateTimeImmutable;

class Persona
{
    private PersonaId $id;
    private string $nom;
    private ?string $cognoms;
    private Slug $slug;

    private ?int $sexeId;                // FK -> aux_sexe
    private ?int $anyNaixement;
    private ?int $mesNaixement;
    private ?int $diaNaixement;
    private ?int $anyDefuncio;
    private ?int $mesDefuncio;
    private ?int $diaDefuncio;

    private ?int $paisAutorId;           // FK -> aux_paisos
    private ?int $ciutatNaixementId;     // FK -> aux_ciutats
    private ?int $ciutatDefuncioId;      // FK -> aux_ciutats
    private ?int $imgId;                 // FK -> aux_imatges

    private ?string $web;
    private ?string $descripcio;

    private DateTimeImmutable $dateCreated;
    private ?DateTimeImmutable $dateModified;

    /** @var Grup[] */
    private array $grups = [];

    public function __construct(
        ?PersonaId $id,
        string $nom,
        ?string $cognoms,
        Slug $slug,
        ?int $sexeId = null,
        ?int $anyNaixement = null,
        ?int $mesNaixement = null,
        ?int $diaNaixement = null,
        ?int $anyDefuncio = null,
        ?int $mesDefuncio = null,
        ?int $diaDefuncio = null,
        ?int $paisAutorId = null,
        ?int $ciutatNaixementId = null,
        ?int $ciutatDefuncioId = null,
        ?int $imgId = null,
        ?string $web = null,
        ?string $descripcio = null,
        ?DateTimeImmutable $dateCreated = null
    ) {
        $this->id = $id ?? new PersonaId();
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

    public function getSexeId(): ?int
    {
        return $this->sexeId;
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

    public function getPaisAutorId(): ?int
    {
        return $this->paisAutorId;
    }
    public function getCiutatNaixementId(): ?int
    {
        return $this->ciutatNaixementId;
    }
    public function getCiutatDefuncioId(): ?int
    {
        return $this->ciutatDefuncioId;
    }
    public function getImgId(): ?int
    {
        return $this->imgId;
    }

    public function getWeb(): ?string
    {
        return $this->web;
    }
    public function getDescripcio(): ?string
    {
        return $this->descripcio;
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

    public function clearGrups(): void
    {
        $this->grups = [];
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
