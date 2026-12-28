<?php

declare(strict_types=1);

namespace App\Domain\Persona\Entity;

use App\Domain\Persona\ValueObject\PersonaGrupId;

final readonly class PersonaGrup
{
    private string $nom;

    public function __construct(
        private PersonaGrupId $id,
        string $nom,
    ) {
        $nom = trim($nom);

        if ('' === $nom) {
            throw new \InvalidArgumentException('El nom del grup no pot estar buit.');
        }

        $this->nom = $nom;
    }

    public function id(): PersonaGrupId
    {
        return $this->id;
    }

    public function nom(): string
    {
        return $this->nom;
    }
}
