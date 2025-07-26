<?php
// src/Infrastructure/Persistence/Doctrine/Entity/GrupDoctrineEntity.php

namespace App\Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

/**
 * @ORM\Entity
 * @ORM\Table(name="db_persones_grups")
 */
class GrupDoctrineEntity
{
    /**
     * @ORM\Id
     * @ORM\Column(type="guid", unique=true)
     * @ORM\GeneratedValue(strategy="UUID")
     */
    private string $id;

    /** @ORM\Column(type="string", length=255) */
    private string $nom_ca;

    /** @ORM\Column(type="string", length=255, nullable=true) */
    private ?string $nom_es;

    /** @ORM\Column(type="string", length=255, nullable=true) */
    private ?string $nom_en;

    /** @ORM\Column(type="string", length=255, nullable=true) */
    private ?string $nom_it;

    /** @ORM\Column(type="string", length=255, nullable=true) */
    private ?string $nom_fr;

    /**
     * Relación inversa con Persona
     * @ORM\ManyToMany(targetEntity="PersonaDoctrineEntity", mappedBy="grups")
     */
    private Collection $personas;

    public function __construct()
    {
        $this->personas = new ArrayCollection();
    }

    // ----------- GETTERS & SETTERS ----------- //

    public function getId(): string
    {
        return $this->id;
    }

    public function getNomCa(): string
    {
        return $this->nom_ca;
    }

    public function setNomCa(string $nomCa): self
    {
        $this->nom_ca = $nomCa;
        return $this;
    }

    public function getNomEs(): ?string
    {
        return $this->nom_es;
    }

    public function setNomEs(?string $nomEs): self
    {
        $this->nom_es = $nomEs;
        return $this;
    }

    public function getNomEn(): ?string
    {
        return $this->nom_en;
    }

    public function setNomEn(?string $nomEn): self
    {
        $this->nom_en = $nomEn;
        return $this;
    }

    public function getNomIt(): ?string
    {
        return $this->nom_it;
    }

    public function setNomIt(?string $nomIt): self
    {
        $this->nom_it = $nomIt;
        return $this;
    }

    public function getNomFr(): ?string
    {
        return $this->nom_fr;
    }

    public function setNomFr(?string $nomFr): self
    {
        $this->nom_fr = $nomFr;
        return $this;
    }

    /**
     * @return Collection|PersonaDoctrineEntity[]
     */
    public function getPersonas(): Collection
    {
        return $this->personas;
    }

    public function addPersona(PersonaDoctrineEntity $persona): self
    {
        if (!$this->personas->contains($persona)) {
            $this->personas[] = $persona;
            $persona->addGrup($this);
        }
        return $this;
    }

    public function removePersona(PersonaDoctrineEntity $persona): self
    {
        if ($this->personas->removeElement($persona)) {
            $persona->removeGrup($this);
        }
        return $this;
    }
}
