<?php
// src/Infrastructure/Persistence/Doctrine/Entity/PersonaDoctrineEntity.php

namespace Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Ramsey\Uuid\Uuid;

#[ORM\Entity]
#[ORM\Table(name: "db_persones")]
class PersonaDoctrineEntity
{
    #[ORM\Id]
    #[ORM\Column(type: "uuid_binary", unique: true)]
    private string $id;

    #[ORM\Column(type: "string", length: 255)]
    private string $nom;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    private ?string $cognoms;

    #[ORM\Column(type: "string", length: 255)]
    private string $slug;

    #[ORM\Column(type: "integer", nullable: true)]
    private ?int $sexe;

    #[ORM\Column(type: "integer", nullable: true)]
    private ?int $moviment;

    #[ORM\Column(name: "anyNaixement", type: "integer", nullable: true)]
    private ?int $any_naixement;

    #[ORM\Column(name: "mesNaixement", type: "integer", nullable: true)]
    private ?int $mes_naixement;

    #[ORM\Column(name: "diaNaixement", type: "integer", nullable: true)]
    private ?int $dia_naixement;

    #[ORM\Column(name: "anyDefuncio", type: "integer", nullable: true)]
    private ?int $any_defuncio;

    #[ORM\Column(name: "mesDefuncio", type: "integer", nullable: true)]
    private ?int $mes_defuncio;

    #[ORM\Column(name: "diaDefuncio", type: "integer", nullable: true)]
    private ?int $dia_defuncio;

    #[ORM\Column(name: "paisAutor", type: "string", length: 255, nullable: true)]
    private ?string $pais_autor;

    #[ORM\Column(name: "ciutatNaixement", type: "string", length: 255, nullable: true)]
    private ?string $ciutat_naixement;

    #[ORM\Column(name: "ciutatDefuncio", type: "string", length: 255, nullable: true)]
    private ?string $ciutat_defuncio;

    #[ORM\Column(name: "descripcioCast", type: "text", nullable: true)]
    private ?string $descripcio_cast;

    #[ORM\Column(name: "descripcioEng", type: "text", nullable: true)]
    private ?string $descripcio_eng;

    #[ORM\Column(name: "descripcioIt", type: "text", nullable: true)]
    private ?string $descripcio_it;

    #[ORM\Column(name: "dateCreated", type: "datetime_immutable")]
    private \DateTimeImmutable $date_created;

    #[ORM\Column(name: "dateModified", type: "datetime_immutable", nullable: true)]
    private ?\DateTimeImmutable $date_modified;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    private ?string $img;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    private ?string $web;

    #[ORM\Column(type: "text", nullable: true)]
    private ?string $descripcio;

    #[ORM\Column(type: "boolean")]
    private bool $visibilitat;

    #[ORM\ManyToMany(targetEntity: GrupDoctrineEntity::class, inversedBy: "personas")]
    #[ORM\JoinTable(
        name: "db_persones_grups_relacions",
        joinColumns: [new ORM\JoinColumn(name: "persona_id", referencedColumnName: "id")],
        inverseJoinColumns: [new ORM\JoinColumn(name: "grup_id", referencedColumnName: "id")]
    )]
    private Collection $grups;

    public function __construct()
    {
        $this->id = Uuid::uuid7()->toString(); // Genera UUID v7
        $this->grups = new ArrayCollection();
        $this->date_created = new \DateTimeImmutable();
        $this->visibilitat = true;
    }

    // ----------- GETTERS & SETTERS ----------- //

    public function getId(): string
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getCognoms(): ?string
    {
        return $this->cognoms;
    }

    public function setCognoms(?string $cognoms): self
    {
        $this->cognoms = $cognoms;
        return $this;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): self
    {
        $this->slug = $slug;
        return $this;
    }

    public function getSexe(): ?int
    {
        return $this->sexe;
    }

    public function setSexe(?int $sexe): self
    {
        $this->sexe = $sexe;
        return $this;
    }

    public function getMoviment(): ?int
    {
        return $this->moviment;
    }

    public function setMoviment(?int $moviment): self
    {
        $this->moviment = $moviment;
        return $this;
    }

    public function getAnyNaixement(): ?int
    {
        return $this->any_naixement;
    }

    public function setAnyNaixement(?int $any): self
    {
        $this->any_naixement = $any;
        return $this;
    }

    public function getMesNaixement(): ?int
    {
        return $this->mes_naixement;
    }

    public function setMesNaixement(?int $mes): self
    {
        $this->mes_naixement = $mes;
        return $this;
    }

    public function getDiaNaixement(): ?int
    {
        return $this->dia_naixement;
    }

    public function setDiaNaixement(?int $dia): self
    {
        $this->dia_naixement = $dia;
        return $this;
    }

    public function getAnyDefuncio(): ?int
    {
        return $this->any_defuncio;
    }

    public function setAnyDefuncio(?int $any): self
    {
        $this->any_defuncio = $any;
        return $this;
    }

    public function getMesDefuncio(): ?int
    {
        return $this->mes_defuncio;
    }

    public function setMesDefuncio(?int $mes): self
    {
        $this->mes_defuncio = $mes;
        return $this;
    }

    public function getDiaDefuncio(): ?int
    {
        return $this->dia_defuncio;
    }

    public function setDiaDefuncio(?int $dia): self
    {
        $this->dia_defuncio = $dia;
        return $this;
    }

    public function getPaisAutor(): ?string
    {
        return $this->pais_autor;
    }

    public function setPaisAutor(?string $pais): self
    {
        $this->pais_autor = $pais;
        return $this;
    }

    public function getCiutatNaixement(): ?string
    {
        return $this->ciutat_naixement;
    }

    public function setCiutatNaixement(?string $ciutat): self
    {
        $this->ciutat_naixement = $ciutat;
        return $this;
    }

    public function getCiutatDefuncio(): ?string
    {
        return $this->ciutat_defuncio;
    }

    public function setCiutatDefuncio(?string $ciutat): self
    {
        $this->ciutat_defuncio = $ciutat;
        return $this;
    }

    public function getImg(): ?string
    {
        return $this->img;
    }

    public function setImg(?string $img): self
    {
        $this->img = $img;
        return $this;
    }

    public function getWeb(): ?string
    {
        return $this->web;
    }

    public function setWeb(?string $web): self
    {
        $this->web = $web;
        return $this;
    }

    public function getDescripcio(): ?string
    {
        return $this->descripcio;
    }

    public function setDescripcio(?string $desc): self
    {
        $this->descripcio = $desc;
        return $this;
    }

    public function getDescripcioCast(): ?string
    {
        return $this->descripcio_cast;
    }

    public function setDescripcioCast(?string $desc): self
    {
        $this->descripcio_cast = $desc;
        return $this;
    }

    public function getDescripcioEng(): ?string
    {
        return $this->descripcio_eng;
    }

    public function setDescripcioEng(?string $desc): self
    {
        $this->descripcio_eng = $desc;
        return $this;
    }

    public function getDescripcioIt(): ?string
    {
        return $this->descripcio_it;
    }

    public function setDescripcioIt(?string $desc): self
    {
        $this->descripcio_it = $desc;
        return $this;
    }

    public function isVisibilitat(): bool
    {
        return $this->visibilitat;
    }

    public function isVisible(): bool
    {
        return $this->visibilitat;
    }

    public function setVisibilitat(bool $visible): self
    {
        $this->visibilitat = $visible;
        return $this;
    }


    public function getDateCreated(): \DateTimeImmutable
    {
        return $this->date_created;
    }

    public function setDateCreated(\DateTimeImmutable $date): self
    {
        $this->date_created = $date;
        return $this;
    }

    public function getDateModified(): ?\DateTimeImmutable
    {
        return $this->date_modified;
    }

    public function setDateModified(?\DateTimeImmutable $date): self
    {
        $this->date_modified = $date;
        return $this;
    }

    /**
     * @return Collection|GrupDoctrineEntity[]
     */
    public function getGrups(): Collection
    {
        return $this->grups;
    }

    public function addGrup(GrupDoctrineEntity $grup): self
    {
        if (!$this->grups->contains($grup)) {
            $this->grups[] = $grup;
            $grup->addPersona($this);
        }
        return $this;
    }

    public function removeGrup(GrupDoctrineEntity $grup): self
    {
        if ($this->grups->removeElement($grup)) {
            $grup->removePersona($this);
        }
        return $this;
    }
}
