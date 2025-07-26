<?php

namespace App\Application\Dto;

class PersonaSummaryDto
{
    public string $id;
    public string $nomComplet;
    public ?string $paisAutor;
    public array $grups;
    public string $anys;

    public function __construct(
        string $id,
        string $nomComplet,
        ?string $paisAutor,
        array $grups,
        string $anys
    ) {
        $this->id = $id;
        $this->nomComplet = $nomComplet;
        $this->paisAutor = $paisAutor;
        $this->grups = $grups;
        $this->anys = $anys;
    }
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nomComplet' => $this->nomComplet,
            'paisAutor' => $this->paisAutor,
            'grups' => $this->grups,
            'anys' => $this->anys,
        ];
    }
}
