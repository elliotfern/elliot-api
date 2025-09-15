<?php

namespace Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity]
#[ORM\Table(name: "db_persones")]
class PersonaDoctrineEntity
{
    #[ORM\Id]
    #[ORM\Column(type: "uuid_binary", unique: true)]
    #[ORM\GeneratedValue(strategy: "NONE")]
    private string $id;

    #[ORM\Column(type: "string", length: 255)]
    private string $nom;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    private ?string $cognoms = null;

    #[ORM\Column(type: "string", length: 255, unique: true)]
    private string $slug;

    #[ORM\Column(name: "sexe_id", type: "smallint", nullable: true)]
    private ?int $sexeId = null;

    #[ORM\Column(name: "any_naixement", type: "smallint", nullable: true)]
    private ?int $anyNaixement = null;

    #[ORM\Column(name: "mes_naixement", type: "smallint", nullable: true)]
    private ?int $mesNaixement = null;

    #[ORM\Column(name: "dia_naixement", type: "smallint", nullable: true)]
    private ?int $diaNaixement = null;

    #[ORM\Column(name: "any_defuncio", type: "smallint", nullable: true)]
    private ?int $anyDefuncio = null;

    #[ORM\Column(name: "mes_defuncio", type: "smallint", nullable: true)]
    private ?int $mesDefuncio = null;

    #[ORM\Column(name: "dia_defuncio", type: "smallint", nullable: true)]
    private ?int $diaDefuncio = null;

    #[ORM\Column(name: "pais_autor_id", type: "smallint", nullable: true)]
    private ?int $paisAutorId = null;

    #[ORM\Column(name: "img_id", type: "smallint", nullable: true)]
    private ?int $imgId = null;

    #[ORM\Column(name: "ciutat_naixement_id", type: "smallint", nullable: true)]
    private ?int $ciutatNaixementId = null;

    #[ORM\Column(name: "ciutat_defuncio_id", type: "smallint", nullable: true)]
    private ?int $ciutatDefuncioId = null;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    private ?string $web = null;

    #[ORM\Column(type: "text", nullable: true)]
    private ?string $descripcio = null;

    #[ORM\Column(name: "created_at", type: "datetime_immutable")]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(name: "updated_at", type: "datetime_immutable", nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\ManyToMany(targetEntity: GrupDoctrineEntity::class, inversedBy: "persones")]
    #[ORM\JoinTable(
        name: "db_persones_grups_relacions", // o el nombre real de tu tabla puente
        joinColumns: [new ORM\JoinColumn(name: "persona_id", referencedColumnName: "id", onDelete: "CASCADE")],
        inverseJoinColumns: [new ORM\JoinColumn(name: "grup_id", referencedColumnName: "id", onDelete: "CASCADE")]
    )]

    private Collection $grups;


    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->grups = new ArrayCollection();
    }

    // -------- Getters / Setters -------- //
    public function getId(): string
    {
        return $this->id;
    }
    public function setId(string $id): self
    {
        $this->id = $id;
        return $this;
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

    public function getSexeId(): ?int
    {
        return $this->sexeId;
    }
    public function setSexeId(?int $sexeId): self
    {
        $this->sexeId = $sexeId;
        return $this;
    }

    public function getAnyNaixement(): ?int
    {
        return $this->anyNaixement;
    }
    public function setAnyNaixement(?int $any): self
    {
        $this->anyNaixement = $any;
        return $this;
    }

    public function getMesNaixement(): ?int
    {
        return $this->mesNaixement;
    }
    public function setMesNaixement(?int $mes): self
    {
        $this->mesNaixement = $mes;
        return $this;
    }

    public function getDiaNaixement(): ?int
    {
        return $this->diaNaixement;
    }
    public function setDiaNaixement(?int $dia): self
    {
        $this->diaNaixement = $dia;
        return $this;
    }

    public function getAnyDefuncio(): ?int
    {
        return $this->anyDefuncio;
    }
    public function setAnyDefuncio(?int $any): self
    {
        $this->anyDefuncio = $any;
        return $this;
    }

    public function getMesDefuncio(): ?int
    {
        return $this->mesDefuncio;
    }
    public function setMesDefuncio(?int $mes): self
    {
        $this->mesDefuncio = $mes;
        return $this;
    }

    public function getDiaDefuncio(): ?int
    {
        return $this->diaDefuncio;
    }
    public function setDiaDefuncio(?int $dia): self
    {
        $this->diaDefuncio = $dia;
        return $this;
    }

    public function getPaisAutorId(): ?int
    {
        return $this->paisAutorId;
    }
    public function setPaisAutorId(?int $id): self
    {
        $this->paisAutorId = $id;
        return $this;
    }

    public function getImgId(): ?int
    {
        return $this->imgId;
    }
    public function setImgId(?int $id): self
    {
        $this->imgId = $id;
        return $this;
    }

    public function getCiutatNaixementId(): ?int
    {
        return $this->ciutatNaixementId;
    }
    public function setCiutatNaixementId(?int $id): self
    {
        $this->ciutatNaixementId = $id;
        return $this;
    }

    public function getCiutatDefuncioId(): ?int
    {
        return $this->ciutatDefuncioId;
    }
    public function setCiutatDefuncioId(?int $id): self
    {
        $this->ciutatDefuncioId = $id;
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
    public function setDescripcio(?string $descripcio): self
    {
        $this->descripcio = $descripcio;
        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
    public function setCreatedAt(\DateTimeImmutable $date): self
    {
        $this->createdAt = $date;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }
    public function setUpdatedAt(?\DateTimeImmutable $date): self
    {
        $this->updatedAt = $date;
        return $this;
    }

    public function getGrups(): Collection
    {
        return $this->grups;
    }

    public function addGrup(GrupDoctrineEntity $grup): self
    {
        if (!$this->grups->contains($grup)) {
            $this->grups->add($grup);
            // si tienes el lado inverso en GrupDoctrineEntity, sincronízalo:
            // $grup->addPersona($this);
        }
        return $this;
    }

    public function removeGrup(GrupDoctrineEntity $grup): self
    {
        if ($this->grups->removeElement($grup)) {
            // $grup->removePersona($this);
        }
        return $this;
    }
}
