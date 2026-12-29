<?php

declare(strict_types=1);

namespace App\Presentation\Http\Dto\Persona;

use App\Application\Persona\ReadModel\PersonaDetallada;
use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Pais\Entity\Pais;
use App\Domain\Persona\Entity\Persona;
use App\Domain\Persona\Entity\PersonaGrup;

final readonly class PersonaResponse
{
    /**
     * @param list<PersonaGrup> $grups
     */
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
        private ?Pais $paisAutor = null,
        private ?Imatge $imatge = null,
        private ?Ciutat $ciutatNaixement = null,
        private ?Pais $paisNaixement = null,
        private ?Ciutat $ciutatDefuncio = null,
        private ?Pais $paisDefuncio = null,
        private array $grups = [],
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
            grups: [],
        );
    }

    public static function fromReadModel(PersonaDetallada $readModel): self
    {
        $persona = $readModel->persona;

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
            paisAutor: $readModel->paisAutor,
            imatge: $readModel->imatge,
            ciutatNaixement: $readModel->ciutatNaixement,
            paisNaixement: $readModel->paisNaixement,
            ciutatDefuncio: $readModel->ciutatDefuncio,
            paisDefuncio: $readModel->paisDefuncio,
            grups: $readModel->grups,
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
            'pais_autor' => self::paisToArray($this->paisAutor),
            'imatge' => self::imatgeToArray($this->imatge),
            'ciutat_naixement' => self::ciutatToArray(
                $this->ciutatNaixement,
                $this->paisNaixement,
            ),
            'ciutat_defuncio' => self::ciutatToArray(
                $this->ciutatDefuncio,
                $this->paisDefuncio,
            ),
            'grups' => self::grupsToArray($this->grups),
        ];
    }

    /** @return array{id: string, pais: string}|null */
    private static function paisToArray(?Pais $pais): ?array
    {
        if (null === $pais) {
            return null;
        }

        return [
            'id' => $pais->id()->toString(),
            'pais' => $pais->pais(),
        ];
    }

    /** @return array<string, mixed>|null */
    private static function imatgeToArray(?Imatge $imatge): ?array
    {
        if (null === $imatge) {
            return null;
        }

        return [
            'id' => $imatge->id()->toString(),
            'imatge' => $imatge->imatge(),
            'fitxer' => $imatge->fitxer(),
            'extension' => $imatge->extension(),
            'tipus' => $imatge->tipus()->value,
            'data_imatge' => $imatge->dataImatge()?->format(DATE_ATOM),
            'any' => $imatge->any(),
            'date_created' => $imatge->dateCreated()->format(DATE_ATOM),
            'date_modified' => $imatge->dateModified()?->format(DATE_ATOM),
        ];
    }

    /** @return array<string, mixed>|null */
    private static function ciutatToArray(?Ciutat $ciutat, ?Pais $pais): ?array
    {
        if (null === $ciutat) {
            return null;
        }

        return [
            'id' => $ciutat->id()->toString(),
            'ciutat' => $ciutat->ciutat(),
            'descripcio' => $ciutat->descripcio(),
            'pais' => self::paisToArray($pais),
        ];
    }

    /**
     * @param list<PersonaGrup> $grups
     *
     * @return list<array{id: string, nom: string}>
     */
    private static function grupsToArray(array $grups): array
    {
        return array_map(
            static fn (PersonaGrup $grup): array => [
                'id' => $grup->id()->toString(),
                'nom' => $grup->nom(),
            ],
            $grups,
        );
    }
}
