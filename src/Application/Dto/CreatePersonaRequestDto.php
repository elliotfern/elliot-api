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

    public function __construct(
        string $nom,
        ?string $cognoms,
        string $slug,
        ?int $sexeId,
        ?int $anyNaixement,
        ?int $mesNaixement,
        ?int $diaNaixement,
        ?int $anyDefuncio,
        ?int $mesDefuncio,
        ?int $diaDefuncio,
        ?int $paisAutorId,
        ?int $ciutatNaixementId,
        ?int $ciutatDefuncioId,
        ?int $imgId,
        ?string $web,
        ?string $descripcio
    ) {
        $this->nom = $nom;
        $this->cognoms = $cognoms;
        $this->slug = $slug;
        $this->sexeId = $sexeId;
        $this->anyNaixement = $anyNaixement;
        $this->mesNaixement = $mesNaixement;
        $this->diaNaixement = $diaNaixement;
        $this->anyDefuncio = $anyDefuncio;
        $this->mesDefuncio = $mesDefuncio;
        $this->diaDefuncio = $diaDefuncio;
        $this->paisAutorId = $paisAutorId;
        $this->ciutatNaixementId = $ciutatNaixementId;
        $this->ciutatDefuncioId = $ciutatDefuncioId;
        $this->imgId = $imgId;
        $this->web = $web;
        $this->descripcio = $descripcio;
    }

    public static function fromArray(array $data): self
    {
        if (!isset($data['nom'], $data['slug'])) {
            throw new \InvalidArgumentException("Els camps 'nom' i 'slug' són obligatoris.");
        }

        $nom      = trim((string)$data['nom']);
        $cognoms  = array_key_exists('cognoms', $data) ? self::nullIfEmpty($data['cognoms']) : null;
        $slug     = trim((string)$data['slug']);

        $sexeId             = self::intOrNull($data['sexeId']            ?? null);
        $anyNaixement       = self::intOrNull($data['anyNaixement']      ?? null);
        $mesNaixement       = self::intOrNull($data['mesNaixement']      ?? null);
        $diaNaixement       = self::intOrNull($data['diaNaixement']      ?? null);
        $anyDefuncio        = self::intOrNull($data['anyDefuncio']       ?? null);
        $mesDefuncio        = self::intOrNull($data['mesDefuncio']       ?? null);
        $diaDefuncio        = self::intOrNull($data['diaDefuncio']       ?? null);
        $paisAutorId        = self::intOrNull($data['paisAutorId']       ?? null);
        $ciutatNaixementId  = self::intOrNull($data['ciutatNaixementId'] ?? null);
        $ciutatDefuncioId   = self::intOrNull($data['ciutatDefuncioId']  ?? null);
        $imgId              = self::intOrNull($data['imgId']             ?? null);
        $web                = array_key_exists('web', $data) ? self::nullIfEmpty($data['web']) : null;
        $descripcio         = array_key_exists('descripcio', $data) ? self::nullIfEmpty($data['descripcio']) : null;

        return new self(
            $nom,
            $cognoms,
            $slug,
            $sexeId,
            $anyNaixement,
            $mesNaixement,
            $diaNaixement,
            $anyDefuncio,
            $mesDefuncio,
            $diaDefuncio,
            $paisAutorId,
            $ciutatNaixementId,
            $ciutatDefuncioId,
            $imgId,
            $web,
            $descripcio
        );
    }

    private static function intOrNull($value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_numeric($value)) {
            return (int) $value;
        }
        throw new \InvalidArgumentException('Valor numèric invàlid: ' . print_r($value, true));
    }

    private static function nullIfEmpty($value): ?string
    {
        if ($value === null) return null;
        $v = is_string($value) ? trim($value) : (string)$value;
        return $v === '' ? null : $v;
    }
}
