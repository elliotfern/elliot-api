<?php

namespace Application\Dto;

class CreatePersonaRequestDto
{
    public string $nom;
    public ?string $cognoms;
    public string $slug;

    public ?int $sexeId;
    public ?int $anyNaixement;
    public ?int $mesNaixement;
    public ?int $diaNaixement;
    public ?int $anyDefuncio;
    public ?int $mesDefuncio;
    public ?int $diaDefuncio;

    public ?int $paisAutorId;
    public ?int $ciutatNaixementId;
    public ?int $ciutatDefuncioId;
    public ?int $imgId;

    public ?string $web;
    public ?string $descripcio;

    /** @var string[] UUIDs de grups a asignar (reemplazo completo) */
    public array $grupIds;

    public function __construct(
        string $nom,
        ?string $cognoms,
        string $slug,
        mixed $sexeId = null,
        mixed $anyNaixement = null,
        mixed $mesNaixement = null,
        mixed $diaNaixement = null,
        mixed $anyDefuncio = null,
        mixed $mesDefuncio = null,
        mixed $diaDefuncio = null,
        mixed $paisAutorId = null,
        mixed $ciutatNaixementId = null,
        mixed $ciutatDefuncioId = null,
        mixed $imgId = null,
        ?string $web = null,
        ?string $descripcio = null,
        array $grupIds = []
    ) {
        $this->nom = $nom;
        $this->cognoms = $cognoms;
        $this->slug = $slug;

        $this->sexeId = $this->normalizeInt($sexeId);
        $this->anyNaixement = $this->normalizeInt($anyNaixement);
        $this->mesNaixement = $this->normalizeInt($mesNaixement);
        $this->diaNaixement = $this->normalizeInt($diaNaixement);
        $this->anyDefuncio = $this->normalizeInt($anyDefuncio);
        $this->mesDefuncio = $this->normalizeInt($mesDefuncio);
        $this->diaDefuncio = $this->normalizeInt($diaDefuncio);

        $this->paisAutorId = $this->normalizeInt($paisAutorId);
        $this->ciutatNaixementId = $this->normalizeInt($ciutatNaixementId);
        $this->ciutatDefuncioId = $this->normalizeInt($ciutatDefuncioId);
        $this->imgId = $this->normalizeInt($imgId);

        $this->web = $web;
        $this->descripcio = $descripcio;

        // Aseguramos array plano de strings
        $this->grupIds = array_values(array_map('strval', $grupIds));
    }

    private function normalizeInt(mixed $value): ?int
    {
        return ($value === null || $value === '' || !is_numeric($value))
            ? null
            : (int) $value;
    }
}
