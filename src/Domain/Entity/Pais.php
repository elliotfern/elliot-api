<?php

namespace Domain\Entity;

use Domain\ValueObject\PaisId;

final class Pais
{
    private PaisId $id;
    private string $nomCa;
    private string $nomEn;
    private \DateTimeImmutable $createdAt;
    private \DateTimeImmutable $updatedAt;

    private function __construct() {}

    /** Para crear un país nuevo (caso de uso Create): created=updated=now */
    public static function create(PaisId $id, string $nomCa, string $nomEn, \DateTimeImmutable $now): self
    {
        $self = new self();
        $self->id = $id;
        $self->renameCa($nomCa);
        $self->renameEn($nomEn);
        $self->createdAt = $now;
        $self->updatedAt = $now;
        return $self;
    }

    /** Para rehidratar desde BD (casos Get/List o tras guardar) */
    public static function rehydrate(
        PaisId $id,
        string $nomCa,
        string $nomEn,
        \DateTimeImmutable $createdAt,
        \DateTimeImmutable $updatedAt
    ): self {
        $self = new self();
        $self->id = $id;
        $self->renameCa($nomCa);
        $self->renameEn($nomEn);
        $self->createdAt = $createdAt;
        $self->updatedAt = $updatedAt;
        return $self;
    }

    /** Lógica de dominio */
    public function renameCa(string $nouNom): void
    {
        $s = trim($nouNom);
        if ($s === '') {
            throw new \InvalidArgumentException('nomCa no pot ser buit');
        }
        $this->nomCa = $s;
    }

    public function renameEn(string $nouNom): void
    {
        $s = trim($nouNom);
        if ($s === '') {
            throw new \InvalidArgumentException('nomEn no pot ser buit');
        }
        $this->nomEn = $s;
    }

    /** Marca actualizado (úsalo en Update si quieres reflejarlo en dominio) */
    public function touch(\DateTimeImmutable $now): void
    {
        $this->updatedAt = $now;
    }

    /** Getters */
    public function getId(): PaisId
    {
        return $this->id;
    }
    public function getNomCa(): string
    {
        return $this->nomCa;
    }
    public function getNomEn(): string
    {
        return $this->nomEn;
    }
    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
