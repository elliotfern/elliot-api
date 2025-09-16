<?php

namespace Domain\Entity;

use Domain\ValueObject\PaisId;

final class Pais
{
    private PaisId $id;
    private string $nomCa;
    private string $nomEn;

    public function __construct(PaisId $id, string $nomCa, string $nomEn)
    {
        $this->id = $id;
        $this->renameCa($nomCa);
        $this->renameEn($nomEn);
    }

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

    public function renameCa(string $nouNom): void
    {
        $this->nomCa = trim($nouNom);
    }
    public function renameEn(string $nouNom): void
    {
        $this->nomEn = trim($nouNom);
    }
}
