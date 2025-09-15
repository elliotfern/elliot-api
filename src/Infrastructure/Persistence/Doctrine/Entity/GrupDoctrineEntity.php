<?php
// src/Infrastructure/Persistence/Doctrine/Entity/GrupDoctrineEntity.php

namespace Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Ramsey\Uuid\Uuid;

#[ORM\Entity]
#[ORM\Table(name: "db_persones_grups")]
class GrupDoctrineEntity
{
    #[ORM\Id]
    #[ORM\Column(type: "uuid_binary", unique: true)]
    private string $id;

    #[ORM\Column(name: "grup_ca", type: "string", length: 255)]
    private string $nom_ca;

    #[ORM\Column(name: "grup_es", type: "string", length: 255, nullable: true)]
    private ?string $nom_es;

    #[ORM\Column(name: "grup_en", type: "string", length: 255, nullable: true)]
    private ?string $nom_en;

    #[ORM\Column(name: "grup_it", type: "string", length: 255, nullable: true)]
    private ?string $nom_it;

    #[ORM\Column(name: "grup_fr", type: "string", length: 255, nullable: true)]
    private ?string $nom_fr;

    #[ORM\ManyToMany(targetEntity: PersonaDoctrineEntity::class, mappedBy: "grups")]
    private Collection $persones;

    public function __construct()
    {
        $this->id = Uuid::uuid7()->toString(); // Genera UUID v7
        $this->persones = new ArrayCollection();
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
        return $this->persones;
    }

    public function addPersona(PersonaDoctrineEntity $persona): self
    {
        if (!$this->persones->contains($persona)) {
            $this->persones[] = $persona;
            $persona->addGrup($this);
        }
        return $this;
    }

    public function removePersona(PersonaDoctrineEntity $persona): self
    {
        if ($this->persones->removeElement($persona)) {
            $persona->removeGrup($this);
        }
        return $this;
    }
}
