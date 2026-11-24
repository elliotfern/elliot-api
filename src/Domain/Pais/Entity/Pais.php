<?php

declare(strict_types=1);

namespace App\Domain\Pais\Entity;

use App\Domain\Pais\ValueObject\PaisId;

final class Pais
{
    private string $pais;

    public function __construct(
        private readonly PaisId $id,
        string $pais,
        private readonly \DateTimeImmutable $createdAt,
        private \DateTimeImmutable $updatedAt,
    ) {
        $this->pais = $this->normalitzarNom($pais);
    }

    public function id(): PaisId
    {
        return $this->id;
    }

    public function pais(): string
    {
        return $this->pais;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function rename(string $pais): void
    {
        $nomNormalitzat = $this->normalitzarNom($pais);

        $this->pais = $nomNormalitzat;
        $this->updatedAt = new \DateTimeImmutable();
    }

    private function normalitzarNom(string $pais): string
    {
        $nomNormalitzat = trim($pais);

        if ($nomNormalitzat === '') {
            throw new \InvalidArgumentException(
                'El nombre del país no puede estar vacío.'
            );
        }

        return $nomNormalitzat;
    }
}
