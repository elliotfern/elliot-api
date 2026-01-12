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

    /** Nuevo país: created=updated=now (inyectado por el caso de uso) */
    public static function create(PaisId $id, string $nomCa, string $nomEn, \DateTimeImmutable $now): self
    {
        $self = new self();
        $self->id = $id;
        $self->nomCa = self::sanitizeName($nomCa);
        $self->nomEn = self::sanitizeName($nomEn);
        $self->createdAt = $now;
        $self->updatedAt = $now;
        return $self;
    }

    /** Reconstrucción desde estado persistido (p. ej. mapper) */
    public static function fromState(
        PaisId $id,
        string $nomCa,
        string $nomEn,
        \DateTimeImmutable $createdAt,
        \DateTimeImmutable $updatedAt
    ): self {
        if ($updatedAt < $createdAt) {
            throw new \InvalidArgumentException('updatedAt no pot ser anterior a createdAt');
        }
        $self = new self();
        $self->id = $id;
        $self->nomCa = self::sanitizeName($nomCa);
        $self->nomEn = self::sanitizeName($nomEn);
        $self->createdAt = $createdAt;
        $self->updatedAt = $updatedAt;
        return $self;
    }

    /** Reglas de dominio */
    public function renameCa(string $nouNom, \DateTimeImmutable $now): void
    {
        $this->nomCa = self::sanitizeName($nouNom);
        $this->updatedAt = $now;
    }

    public function renameEn(string $nouNom, \DateTimeImmutable $now): void
    {
        $this->nomEn = self::sanitizeName($nouNom);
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

    /** Normalización/validación de nombre (dominio, no UI) */
    private static function sanitizeName(string $v): string
    {
        $s = trim($v);
        if ($s === '') throw new \InvalidArgumentException('El nom no pot ser buit');
        if (mb_strlen($s) > 255) throw new \InvalidArgumentException('El nom excedeix 255 caràcters');
        return $s;
    }
}
