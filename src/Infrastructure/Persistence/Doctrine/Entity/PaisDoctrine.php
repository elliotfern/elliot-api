<?php

namespace Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Uuid;

#[ORM\Entity]
#[ORM\Table(name: 'db_geo_paisos')]
#[ORM\HasLifecycleCallbacks]
class PaisDoctrine
{
    #[ORM\Id]
    #[ORM\Column(name: 'id', type: "uuid_binary", unique: true)]
    #[ORM\GeneratedValue(strategy: "NONE")]
    private string $id; // aquí Doctrine guarda string UUID (lo convierte a bytes con UuidBinaryType)

    #[ORM\Column(name: 'pais_en', type: 'string', length: 255)]
    private string $paisEn;

    #[ORM\Column(name: 'pais_ca', type: 'string', length: 266)]
    private string $paisCa;

    #[ORM\PrePersist]
    public function ensureUuid(): void
    {
        if (empty($this->id)) {
            // Generamos un string UUID v7
            $this->id = Uuid::uuid7()->toString();
        }
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $uuid): void
    {
        $this->id = $uuid;
    }

    public function getPaisEn(): string
    {
        return $this->paisEn;
    }
    public function setPaisEn(string $v): void
    {
        $this->paisEn = $v;
    }

    public function getPaisCa(): string
    {
        return $this->paisCa;
    }
    public function setPaisCa(string $v): void
    {
        $this->paisCa = $v;
    }
}
