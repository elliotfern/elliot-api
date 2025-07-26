<?php

namespace App\Domain\Entity;

use Ramsey\Uuid\Uuid;
use InvalidArgumentException;

class Grup
{
    private string $id;  // UUID v7
    private string $nomCa;
    private ?string $nomEs;
    private ?string $nomEn;
    private ?string $nomIt;
    private ?string $nomFr;

    public function __construct(
        ?string $id,
        string $nomCa,
        ?string $nomEs = null,
        ?string $nomEn = null,
        ?string $nomIt = null,
        ?string $nomFr = null
    ) {
        if ($id === null) {
            $this->id = Uuid::uuid7()->toString();
        } elseif (!Uuid::isValid($id)) {
            throw new InvalidArgumentException("Invalid UUID format for Grup");
        } else {
            $this->id = $id;
        }

        $this->nomCa = $nomCa;
        $this->nomEs = $nomEs;
        $this->nomEn = $nomEn;
        $this->nomIt = $nomIt;
        $this->nomFr = $nomFr;
    }

    public function getId(): string
    {
        return $this->id;
    }
    public function getNomCa(): string
    {
        return $this->nomCa;
    }
    public function getNomEs(): ?string
    {
        return $this->nomEs;
    }
    public function getNomEn(): ?string
    {
        return $this->nomEn;
    }
    public function getNomIt(): ?string
    {
        return $this->nomIt;
    }
    public function getNomFr(): ?string
    {
        return $this->nomFr;
    }
}
