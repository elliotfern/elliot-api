<?php

declare(strict_types=1);

namespace App\Application\Persona\Dto;

final readonly class ActualizarPersonaInput
{
    public function __construct(
        public string $sexe,
        public string $imatgeId,
        public ?string $nom = null,
        public ?string $cognoms = null,
        public ?string $slug = null,
        public ?int $diaNaixement = null,
        public ?int $mesNaixement = null,
        public ?int $anyNaixement = null,
        public ?int $diaDefuncio = null,
        public ?int $mesDefuncio = null,
        public ?int $anyDefuncio = null,
        public ?string $paisAutorId = null,
        public ?string $ciutatNaixementId = null,
        public ?string $ciutatDefuncioId = null,
        public ?string $web = null,
        public ?string $descripcio = null,

        /** @var list<string>|null */
        public ?array $grupIds = null,
    ) {}

    public function withImatgeId(string $imatgeId): self
    {
        return new self(
            sexe: $this->sexe,
            imatgeId: $imatgeId,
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
}
