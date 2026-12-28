<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Persona;

use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Pais\ValueObject\PaisId;
use App\Domain\Persona\Entity\Persona;
use App\Domain\Persona\Enum\Sexe;
use App\Domain\Persona\Repository\PersonaRepository;
use App\Domain\Persona\ValueObject\DataBiografica;
use App\Domain\Persona\ValueObject\PersonaGrupId;
use App\Domain\Persona\ValueObject\PersonaUuid;
use App\Infrastructure\Persistence\Database\Tables;
use Doctrine\DBAL\Connection;

final readonly class DbalPersonaRepository implements PersonaRepository
{
    public function __construct(
        private Connection $connection,
    ) {}

    public function create(Persona $persona): void
    {
        $this->connection->insert(Tables::PERSONES, [
            'id' => $persona->id()->toBytes(),
            'nom' => $persona->nom(),
            'cognoms' => $persona->cognoms(),
            'slug' => $persona->slug(),
            'sexe' => $persona->sexe()->value,
            'any_naixement' => $persona->dataNaixement()->any(),
            'mes_naixement' => $persona->dataNaixement()->mes(),
            'dia_naixement' => $persona->dataNaixement()->dia(),
            'any_defuncio' => $persona->dataDefuncio()->any(),
            'mes_defuncio' => $persona->dataDefuncio()->mes(),
            'dia_defuncio' => $persona->dataDefuncio()->dia(),
            'pais_autor_id' => $persona->paisAutorId()?->value(),
            'img_id' => $persona->imatgeId()->value(),
            'ciutat_naixement_id' => $persona->ciutatNaixementId()?->value(),
            'ciutat_defuncio_id' => $persona->ciutatDefuncioId()?->value(),
            'web' => $persona->web(),
            'descripcio' => $persona->descripcio(),
            'created_at' => $persona->createdAt()?->format('Y-m-d H:i:s.u'),
            'updated_at' => $persona->updatedAt()?->format('Y-m-d H:i:s.u'),
        ]);
    }

    public function update(Persona $persona): void
    {
        $this->connection->update(
            Tables::PERSONES,
            [
                'nom' => $persona->nom(),
                'cognoms' => $persona->cognoms(),
                'slug' => $persona->slug(),
                'sexe' => $persona->sexe()->value,
                'any_naixement' => $persona->dataNaixement()->any(),
                'mes_naixement' => $persona->dataNaixement()->mes(),
                'dia_naixement' => $persona->dataNaixement()->dia(),
                'any_defuncio' => $persona->dataDefuncio()->any(),
                'mes_defuncio' => $persona->dataDefuncio()->mes(),
                'dia_defuncio' => $persona->dataDefuncio()->dia(),
                'pais_autor_id' => $persona->paisAutorId()?->value(),
                'img_id' => $persona->imatgeId()->value(),
                'ciutat_naixement_id' => $persona->ciutatNaixementId()?->value(),
                'ciutat_defuncio_id' => $persona->ciutatDefuncioId()?->value(),
                'web' => $persona->web(),
                'descripcio' => $persona->descripcio(),
                'updated_at' => $persona->updatedAt()?->format('Y-m-d H:i:s.u'),
            ],
            [
                'id' => $persona->id()->toBytes(),
            ],
        );
    }

    public function delete(PersonaUuid $id): void
    {
        $this->connection->delete(
            Tables::PERSONES,
            [
                'id' => $id->toBytes(),
            ],
        );
    }

    public function findById(PersonaUuid $id): ?Persona
    {
        $row = $this->connection->fetchAssociative(
            sprintf(
                'SELECT *
                FROM %s
                WHERE id = ?',
                Tables::PERSONES,
            ),
            [$id->toBytes()],
        );

        if (false === $row) {
            return null;
        }

        return $this->map($row);
    }

    public function findBySlug(string $slug): ?Persona
    {
        $row = $this->connection->fetchAssociative(
            sprintf(
                'SELECT *
                FROM %s
                WHERE slug = ?',
                Tables::PERSONES,
            ),
            [$slug],
        );

        if (false === $row) {
            return null;
        }

        return $this->map($row);
    }

    /**
     * @return list<Persona>
     */
    public function findAllPaginated(
        int $limit,
        int $offset,
        ?PersonaGrupId $grupId = null,
    ): array {
        $where = '';
        $params = [];

        if (null !== $grupId) {
            $where = sprintf(
                'WHERE EXISTS (
                    SELECT 1
                    FROM %s pgr
                    WHERE pgr.persona_id = p.id
                    AND pgr.grup_id = ?
                )',
                Tables::PERSONES_GRUPS_RELACIONS,
            );

            $params[] = $grupId->toBytes();
        }

        $rows = $this->connection->fetchAllAssociative(
            sprintf(
                'SELECT p.*
                FROM %s p
                %s
                ORDER BY p.nom ASC, p.cognoms ASC, p.id ASC
                LIMIT %d OFFSET %d',
                Tables::PERSONES,
                $where,
                $limit,
                $offset,
            ),
            $params,
        );

        $persones = [];

        foreach ($rows as $row) {
            $persones[] = $this->map($row);
        }

        return $persones;
    }

    public function countAll(?PersonaGrupId $grupId = null): int
    {
        $where = '';
        $params = [];

        if (null !== $grupId) {
            $where = sprintf(
                'WHERE EXISTS (
                    SELECT 1
                    FROM %s pgr
                    WHERE pgr.persona_id = p.id
                    AND pgr.grup_id = ?
                )',
                Tables::PERSONES_GRUPS_RELACIONS,
            );

            $params[] = $grupId->toBytes();
        }

        return (int) $this->connection->fetchOne(
            sprintf(
                'SELECT COUNT(*)
                FROM %s p
                %s',
                Tables::PERSONES,
                $where,
            ),
            $params,
        );
    }

    /**
     * @param array<string, mixed> $row
     */
    private function map(array $row): Persona
    {
        return new Persona(
            id: PersonaUuid::fromBytes((string) $row['id']),
            nom: null !== $row['nom'] ? (string) $row['nom'] : null,
            cognoms: null !== $row['cognoms'] ? (string) $row['cognoms'] : null,
            slug: null !== $row['slug'] ? (string) $row['slug'] : null,
            sexe: Sexe::from((string) $row['sexe']),
            dataNaixement: new DataBiografica(
                dia: $this->nullableDatePart($row['dia_naixement']),
                mes: $this->nullableDatePart($row['mes_naixement']),
                any: $this->nullableDatePart($row['any_naixement']),
            ),
            dataDefuncio: new DataBiografica(
                dia: $this->nullableDatePart($row['dia_defuncio']),
                mes: $this->nullableDatePart($row['mes_defuncio']),
                any: $this->nullableDatePart($row['any_defuncio']),
            ),
            paisAutorId: null !== $row['pais_autor_id']
                ? new PaisId((string) $row['pais_autor_id'])
                : null,
            imatgeId: new ImatgeId((string) $row['img_id']),
            ciutatNaixementId: null !== $row['ciutat_naixement_id']
                ? new CiutatId((string) $row['ciutat_naixement_id'])
                : null,
            ciutatDefuncioId: null !== $row['ciutat_defuncio_id']
                ? new CiutatId((string) $row['ciutat_defuncio_id'])
                : null,
            web: null !== $row['web'] ? (string) $row['web'] : null,
            descripcio: null !== $row['descripcio']
                ? (string) $row['descripcio']
                : null,
            createdAt: null !== $row['created_at']
                ? new \DateTimeImmutable((string) $row['created_at'])
                : null,
            updatedAt: null !== $row['updated_at']
                ? new \DateTimeImmutable((string) $row['updated_at'])
                : null,
        );
    }

    private function nullableDatePart(mixed $value): ?int
    {
        if (null === $value || 0 === (int) $value) {
            return null;
        }

        return (int) $value;
    }
}
