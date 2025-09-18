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
    private string $id;

    #[ORM\Column(name: 'pais_en', type: 'string', length: 255)]
    private string $paisEn;

    #[ORM\Column(name: 'pais_ca', type: 'string', length: 255)]
    private string $paisCa;

    #[ORM\Column(name: 'created_at', type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(name: 'updated_at', type: 'datetime_immutable')]
    private \DateTimeImmutable $updatedAt;

    #[ORM\PrePersist]
    public function ensureUuid(): void
    {
        if (empty($this->id)) {
            $this->id = Uuid::uuid7()->toString();
        }
    }

    #[ORM\PrePersist]  // <-- faltaba este atributo
    public function onPrePersist(): void
    {
        // Usa UTC si quieres coherencia global:
        // $now = new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
        $now = new \DateTimeImmutable('now');
        $this->createdAt = $this->createdAt ?? $now;
        $this->updatedAt = $now;
    }

    #[ORM\PreUpdate]
    public function onPreUpdate(): void
    {
        $this->updatedAt = new \DateTimeImmutable('now');
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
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
