<?php

declare(strict_types=1);

namespace App\Presentation\Http\Dto\Persona;

use App\Application\Persona\Dto\ActualizarPersonaInput;
use App\Application\Persona\Dto\CrearPersonaInput;

final readonly class PersonaRequest
{
    /**
     * @param list<string>|null $grupIds
     */
    public function __construct(
        public string $sexe,
        public string $imatgeId,
        public ?string $imatge,
        public ?string $nom,
        public ?string $cognoms,
        public ?string $slug,
        public ?int $diaNaixement,
        public ?int $mesNaixement,
        public ?int $anyNaixement,
        public ?int $diaDefuncio,
        public ?int $mesDefuncio,
        public ?int $anyDefuncio,
        public ?string $paisAutorId,
        public ?string $ciutatNaixementId,
        public ?string $ciutatDefuncioId,
        public ?string $web,
        public ?string $descripcio,
        public ?array $grupIds = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            sexe: self::stringValue($data, 'sexe') ?? '',
            imatgeId: self::stringValue($data, 'imatge_id') ?? '',
            imatge: self::stringValue($data, 'imatge'),
            nom: self::stringValue($data, 'nom'),
            cognoms: self::stringValue($data, 'cognoms'),
            slug: self::stringValue($data, 'slug'),
            diaNaixement: self::intValue($data, 'dia_naixement'),
            mesNaixement: self::intValue($data, 'mes_naixement'),
            anyNaixement: self::intValue($data, 'any_naixement'),
            diaDefuncio: self::intValue($data, 'dia_defuncio'),
            mesDefuncio: self::intValue($data, 'mes_defuncio'),
            anyDefuncio: self::intValue($data, 'any_defuncio'),
            paisAutorId: self::stringValue($data, 'pais_autor_id'),
            ciutatNaixementId: self::stringValue($data, 'ciutat_naixement_id'),
            ciutatDefuncioId: self::stringValue($data, 'ciutat_defuncio_id'),
            web: self::stringValue($data, 'web'),
            descripcio: self::stringValue($data, 'descripcio'),
            grupIds: self::stringListValue($data, 'grup_ids'),
        );
    }

    public function toCreateInput(): CrearPersonaInput
    {
        return new CrearPersonaInput(
            sexe: $this->sexe,
            imatgeId: $this->imatgeId,
            nom: $this->nom,
            cognoms: $this->cognoms,
            slug: $this->slug,
            diaNaixement: $this->diaNaixement,
            mesNaixement: $this->mesNaixement,
            anyNaixement: $this->anyNaixement,
            diaDefuncio: $this->diaDefuncio,
            mesDefuncio: $this->mesDefuncio,
            anyDefuncio: $this->anyDefuncio,
            paisAutorId: $this->paisAutorId,
            ciutatNaixementId: $this->ciutatNaixementId,
            ciutatDefuncioId: $this->ciutatDefuncioId,
            web: $this->web,
            descripcio: $this->descripcio,
            grupIds: $this->grupIds ?? [],
        );
    }

    public function toUpdateInput(): ActualizarPersonaInput
    {
        return new ActualizarPersonaInput(
            sexe: $this->sexe,
            imatgeId: $this->imatgeId,
            nom: $this->nom,
            cognoms: $this->cognoms,
            slug: $this->slug,
            diaNaixement: $this->diaNaixement,
            mesNaixement: $this->mesNaixement,
            anyNaixement: $this->anyNaixement,
            diaDefuncio: $this->diaDefuncio,
            mesDefuncio: $this->mesDefuncio,
            anyDefuncio: $this->anyDefuncio,
            paisAutorId: $this->paisAutorId,
            ciutatNaixementId: $this->ciutatNaixementId,
            ciutatDefuncioId: $this->ciutatDefuncioId,
            web: $this->web,
            descripcio: $this->descripcio,
            grupIds: $this->grupIds,
        );
    }

    /** @param array<string, mixed> $data */
    private static function stringValue(array $data, string $key): ?string
    {
        $value = $data[$key] ?? null;

        if (!is_string($value)) {
            return null;
        }

        $value = trim($value);

        return '' !== $value ? $value : null;
    }

    /** @param array<string, mixed> $data */
    private static function intValue(array $data, string $key): ?int
    {
        $value = $data[$key] ?? null;

        if (is_int($value)) {
            return $value;
        }

        if (!is_string($value)) {
            return null;
        }

        $value = trim($value);

        if ('' === $value || !preg_match('/\A-?\d+\z/', $value)) {
            return null;
        }

        $result = filter_var($value, FILTER_VALIDATE_INT);

        return false !== $result ? $result : null;
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return list<string>|null
     */
    private static function stringListValue(array $data, string $key): ?array
    {
        if (!isset($data[$key]) || !is_array($data[$key]) || !array_is_list($data[$key])) {
            return null;
        }

        foreach ($data[$key] as $value) {
            if (!is_string($value)) {
                return null;
            }
        }

        return $data[$key];
    }
}
