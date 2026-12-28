<?php

declare(strict_types=1);

namespace App\Domain\Persona\Entity;

use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Pais\ValueObject\PaisId;
use App\Domain\Persona\Enum\Sexe;
use App\Domain\Persona\ValueObject\DataBiografica;
use App\Domain\Persona\ValueObject\PersonaUuid;

final class Persona
{
    private ?string $nom;
    private ?string $cognoms;
    private ?string $slug;
    private Sexe $sexe;
    private DataBiografica $dataNaixement;
    private DataBiografica $dataDefuncio;
    private ?PaisId $paisAutorId;
    private ImatgeId $imatgeId;
    private ?CiutatId $ciutatNaixementId;
    private ?CiutatId $ciutatDefuncioId;
    private ?string $web;
    private ?string $descripcio;

    public function __construct(
        private readonly PersonaUuid $id,
        ?string $nom,
        ?string $cognoms,
        ?string $slug,
        Sexe $sexe,
        DataBiografica $dataNaixement,
        DataBiografica $dataDefuncio,
        ?PaisId $paisAutorId,
        ImatgeId $imatgeId,
        ?CiutatId $ciutatNaixementId,
        ?CiutatId $ciutatDefuncioId,
        ?string $web,
        ?string $descripcio,
        private readonly ?\DateTimeImmutable $createdAt,
        private ?\DateTimeImmutable $updatedAt,
    ) {
        $this->nom = $this->normalitzarTextOpcional($nom);
        $this->cognoms = $this->normalitzarTextOpcional($cognoms);
        $this->slug = $this->normalitzarTextOpcional($slug);
        $this->sexe = $sexe;
        $this->dataNaixement = $dataNaixement;
        $this->dataDefuncio = $dataDefuncio;
        $this->paisAutorId = $paisAutorId;
        $this->imatgeId = $imatgeId;
        $this->ciutatNaixementId = $ciutatNaixementId;
        $this->ciutatDefuncioId = $ciutatDefuncioId;
        $this->web = $this->normalitzarTextOpcional($web);
        $this->descripcio = $this->normalitzarTextOpcional($descripcio);
    }

    public function id(): PersonaUuid
    {
        return $this->id;
    }

    public function nom(): ?string
    {
        return $this->nom;
    }

    public function cognoms(): ?string
    {
        return $this->cognoms;
    }

    public function slug(): ?string
    {
        return $this->slug;
    }

    public function sexe(): Sexe
    {
        return $this->sexe;
    }

    public function dataNaixement(): DataBiografica
    {
        return $this->dataNaixement;
    }

    public function dataDefuncio(): DataBiografica
    {
        return $this->dataDefuncio;
    }

    public function paisAutorId(): ?PaisId
    {
        return $this->paisAutorId;
    }

    public function imatgeId(): ImatgeId
    {
        return $this->imatgeId;
    }

    public function ciutatNaixementId(): ?CiutatId
    {
        return $this->ciutatNaixementId;
    }

    public function ciutatDefuncioId(): ?CiutatId
    {
        return $this->ciutatDefuncioId;
    }

    public function web(): ?string
    {
        return $this->web;
    }

    public function descripcio(): ?string
    {
        return $this->descripcio;
    }

    public function createdAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function changeNom(?string $nom): void
    {
        $nom = $this->normalitzarTextOpcional($nom);

        if ($this->nom === $nom) {
            return;
        }

        $this->nom = $nom;
        $this->markAsModified();
    }

    public function changeCognoms(?string $cognoms): void
    {
        $cognoms = $this->normalitzarTextOpcional($cognoms);

        if ($this->cognoms === $cognoms) {
            return;
        }

        $this->cognoms = $cognoms;
        $this->markAsModified();
    }

    public function changeSlug(?string $slug): void
    {
        $slug = $this->normalitzarTextOpcional($slug);

        if ($this->slug === $slug) {
            return;
        }

        $this->slug = $slug;
        $this->markAsModified();
    }

    public function changeSexe(Sexe $sexe): void
    {
        if ($this->sexe === $sexe) {
            return;
        }

        $this->sexe = $sexe;
        $this->markAsModified();
    }

    public function changeDataNaixement(DataBiografica $dataNaixement): void
    {
        if ($this->mateixaData($this->dataNaixement, $dataNaixement)) {
            return;
        }

        $this->dataNaixement = $dataNaixement;
        $this->markAsModified();
    }

    public function changeDataDefuncio(DataBiografica $dataDefuncio): void
    {
        if ($this->mateixaData($this->dataDefuncio, $dataDefuncio)) {
            return;
        }

        $this->dataDefuncio = $dataDefuncio;
        $this->markAsModified();
    }

    public function changePaisAutorId(?PaisId $paisAutorId): void
    {
        if ($this->mateixIdentificador(
            $this->paisAutorId?->value(),
            $paisAutorId?->value(),
        )) {
            return;
        }

        $this->paisAutorId = $paisAutorId;
        $this->markAsModified();
    }

    public function changeImatgeId(ImatgeId $imatgeId): void
    {
        if ($this->imatgeId->value() === $imatgeId->value()) {
            return;
        }

        $this->imatgeId = $imatgeId;
        $this->markAsModified();
    }

    public function changeCiutatNaixementId(?CiutatId $ciutatNaixementId): void
    {
        if ($this->mateixIdentificador(
            $this->ciutatNaixementId?->value(),
            $ciutatNaixementId?->value(),
        )) {
            return;
        }

        $this->ciutatNaixementId = $ciutatNaixementId;
        $this->markAsModified();
    }

    public function changeCiutatDefuncioId(?CiutatId $ciutatDefuncioId): void
    {
        if ($this->mateixIdentificador(
            $this->ciutatDefuncioId?->value(),
            $ciutatDefuncioId?->value(),
        )) {
            return;
        }

        $this->ciutatDefuncioId = $ciutatDefuncioId;
        $this->markAsModified();
    }

    public function changeWeb(?string $web): void
    {
        $web = $this->normalitzarTextOpcional($web);

        if ($this->web === $web) {
            return;
        }

        $this->web = $web;
        $this->markAsModified();
    }

    public function changeDescripcio(?string $descripcio): void
    {
        $descripcio = $this->normalitzarTextOpcional($descripcio);

        if ($this->descripcio === $descripcio) {
            return;
        }

        $this->descripcio = $descripcio;
        $this->markAsModified();
    }

    private function normalitzarTextOpcional(?string $valor): ?string
    {
        if (null === $valor) {
            return null;
        }

        $valorNormalitzat = trim($valor);

        return '' === $valorNormalitzat ? null : $valorNormalitzat;
    }

    private function mateixaData(
        DataBiografica $primera,
        DataBiografica $segona,
    ): bool {
        return $primera->dia() === $segona->dia()
            && $primera->mes() === $segona->mes()
            && $primera->any() === $segona->any();
    }

    private function mateixIdentificador(
        ?string $primer,
        ?string $segon,
    ): bool {
        return $primer === $segon;
    }

    private function markAsModified(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }
}
