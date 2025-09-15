<?php

namespace Application\Dto;

class PersonaSummaryDto
{
    public string $id;
    public string $nomComplet;
    public ?string $paisAutor;      // nombre del país
    /** @var array<int,string> */
    public array $grups;
    public string $anys;
    public string $slug;

    public function __construct(
        string $id,
        string $nomComplet,
        ?string $paisAutor,
        array $grups,
        string $anys,
        string $slug
    ) {
        $this->id = $id;
        $this->nomComplet = $nomComplet;
        $this->paisAutor = $paisAutor;
        $this->grups = $grups;
        $this->anys = $anys;
        $this->slug = $slug;
    }

    public function toArray(): array
    {
        return [
            'id'         => $this->id,
            'nomComplet' => $this->nomComplet,
            'paisAutor'  => $this->paisAutor,
            'grups'      => $this->grups,
            'anys'       => $this->anys,
            'slug'       => $this->slug,
        ];
    }
}
