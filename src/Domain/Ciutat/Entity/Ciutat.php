<?php

declare(strict_types=1);

namespace App\Domain\Ciutat\Entity;

use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Pais\ValueObject\PaisId;

final class Ciutat
{
    private string $ciutat;
    private string $descripcio;
    private PaisId $paisId;

    public function __construct(
        private readonly CiutatId $id,
        string $ciutat,
        string $descripcio,
        PaisId $paisId,
        private readonly \DateTimeImmutable $createdAt,
        private \DateTimeImmutable $updatedAt,
    ) {
        $this->ciutat = $this->normalitzarNom($ciutat);
        $this->descripcio = $this->normalitzarDescripcio($descripcio);
        $this->paisId = $paisId;
    }

    public function id(): CiutatId
    {
        return $this->id;
    }

    public function ciutat(): string
    {
        return $this->ciutat;
    }

    public function descripcio(): string
    {
        return $this->descripcio;
    }

    public function paisId(): PaisId
    {
        return $this->paisId;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function rename(string $ciutat): void
    {
        $this->ciutat = $this->normalitzarNom($ciutat);
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function updateDescripcio(string $descripcio): void
    {
        $this->descripcio = $this->normalitzarDescripcio($descripcio);
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function changePais(PaisId $paisId): void
    {
        $this->paisId = $paisId;
        $this->updatedAt = new \DateTimeImmutable();
    }

    private function normalitzarNom(string $ciutat): string
    {
        $nomNormalitzat = trim($ciutat);

        if ($nomNormalitzat === '') {
            throw new \InvalidArgumentException(
                'El nombre de la ciudad no puede estar vacío.'
            );
        }

        return $nomNormalitzat;
    }

    private function normalitzarDescripcio(string $descripcio): string
    {
        $descripcioNormalitzada = trim($descripcio);

        if ($descripcioNormalitzada === '') {
            throw new \InvalidArgumentException(
                'La descripción de la ciudad no puede estar vacía.'
            );
        }

        return $descripcioNormalitzada;
    }
}
