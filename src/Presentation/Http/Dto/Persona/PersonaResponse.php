<?php

declare(strict_types=1);

namespace App\Presentation\Http\Dto\Persona;

use App\Domain\Persona\Entity\Persona;

final readonly class PersonaResponse
{
    public function __construct(
        public string $id,
        public ?string $nom,
        public ?string $cognoms,
        public ?string $slug,
        public string $sexe,
        public ?int $diaNaixement,
        public ?int $mesNaixement,
        public ?int $anyNaixement,
        public ?int $diaDefuncio,
        public ?int $mesDefuncio,
        public ?int $anyDefuncio,
        public ?string $paisAutorId,
        public string $imatgeId,
        public ?string $ciutatNaixementId,
        public ?string $ciutatDefuncioId,
        public ?string $web,
        public ?string $descripcio,
        public ?\DateTimeImmutable $createdAt,
        public ?\DateTimeImmutable $updatedAt,
    ) {}

    public static function fromEntity(Persona $persona): self
    {
        return new self(
            id: $persona->id()->toString(),
            nom: $persona->nom(),
            cognoms: $persona->cognoms(),
            slug: $persona->slug(),
            sexe: $persona->sexe()->value,
            diaNaixement: $persona->dataNaixement()->dia(),
            mesNaixement: $persona->dataNaixement()->mes(),
            anyNaixement: $persona->dataNaixement()->any(),
            diaDefuncio: $persona->dataDefuncio()->dia(),
            mesDefuncio: $persona->dataDefuncio()->mes(),
            anyDefuncio: $persona->dataDefuncio()->any(),
            paisAutorId: $persona->paisAutorId()?->toString(),
            imatgeId: $persona->imatgeId()->toString(),
            ciutatNaixementId: $persona->ciutatNaixementId()?->toString(),
            ciutatDefuncioId: $persona->ciutatDefuncioId()?->toString(),
            web: $persona->web(),
            descripcio: $persona->descripcio(),
            createdAt: $persona->createdAt(),
            updatedAt: $persona->updatedAt(),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'cognoms' => $this->cognoms,
            'slug' => $this->slug,
            'sexe' => $this->sexe,
            'dia_naixement' => $this->diaNaixement,
            'mes_naixement' => $this->mesNaixement,
            'any_naixement' => $this->anyNaixement,
            'dia_defuncio' => $this->diaDefuncio,
            'mes_defuncio' => $this->mesDefuncio,
            'any_defuncio' => $this->anyDefuncio,
            'pais_autor_id' => $this->paisAutorId,
            'imatge_id' => $this->imatgeId,
            'ciutat_naixement_id' => $this->ciutatNaixementId,
            'ciutat_defuncio_id' => $this->ciutatDefuncioId,
            'web' => $this->web,
            'descripcio' => $this->descripcio,
            'created_at' => $this->createdAt?->format(DATE_ATOM),
            'updated_at' => $this->updatedAt?->format(DATE_ATOM),
        ];
    }
}
