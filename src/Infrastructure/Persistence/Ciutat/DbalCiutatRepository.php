<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Ciutat;

use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Ciutat\ReadModel\CiutatAmbPais;
use App\Domain\Ciutat\Repository\CiutatRepository;
use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Pais\ValueObject\PaisId;
use App\Infrastructure\Persistence\Database\Tables;
use Doctrine\DBAL\Connection;

final class DbalCiutatRepository implements CiutatRepository
{
    public function __construct(
        private readonly Connection $connection,
    ) {}

    public function create(Ciutat $ciutat): void
    {
        $this->connection->insert(Tables::CIUTATS, [
            'id' => $ciutat->id()->value(),
            'ciutat' => $ciutat->ciutat(),
            'descripcio' => $ciutat->descripcio(),
            'pais_id' => $ciutat->paisId()->value(),
            'created_at' => $ciutat->createdAt()->format('Y-m-d H:i:s'),
            'updated_at' => $ciutat->updatedAt()->format('Y-m-d H:i:s'),
        ]);
    }

    public function update(Ciutat $ciutat): void
    {
        $this->connection->update(
            Tables::CIUTATS,
            [
                'ciutat' => $ciutat->ciutat(),
                'descripcio' => $ciutat->descripcio(),
                'pais_id' => $ciutat->paisId()->value(),
                'updated_at' => $ciutat->updatedAt()->format('Y-m-d H:i:s'),
            ],
            [
                'id' => $ciutat->id()->value(),
            ]
        );
    }

    public function delete(CiutatId $id): void
    {
        $this->connection->delete(
            Tables::CIUTATS,
            ['id' => $id->value()]
        );
    }

    public function findById(CiutatId $id): ?Ciutat
    {
        $sql = sprintf(
            <<<'SQL'
                SELECT
                    id,
                    ciutat,
                    descripcio,
                    pais_id,
                    created_at,
                    updated_at
                FROM %s
                WHERE id = :id
                SQL,
            Tables::CIUTATS
        );

        $row = $this->connection->fetchAssociative(
            $sql,
            ['id' => $id->value()]
        );

        return false !== $row ? $this->map($row) : null;
    }

    public function findAll(): array
    {
        $sql = sprintf(
            <<<'SQL'
                SELECT
                    id,
                    ciutat,
                    descripcio,
                    pais_id,
                    created_at,
                    updated_at
                FROM %s
                ORDER BY ciutat ASC
                SQL,
            Tables::CIUTATS
        );

        $rows = $this->connection->fetchAllAssociative($sql);

        return array_map(
            fn (array $row): Ciutat => $this->map($row),
            $rows
        );
    }

    public function findByPaisId(PaisId $paisId): array
    {
        $sql = sprintf(
            <<<'SQL'
                SELECT
                    id,
                    ciutat,
                    descripcio,
                    pais_id,
                    created_at,
                    updated_at
                FROM %s
                WHERE pais_id = :paisId
                ORDER BY ciutat ASC
                SQL,
            Tables::CIUTATS
        );

        $rows = $this->connection->fetchAllAssociative(
            $sql,
            ['paisId' => $paisId->value()]
        );

        return array_map(
            fn (array $row): Ciutat => $this->map($row),
            $rows
        );
    }

    public function findAllAmbPais(): array
    {
        $sql = sprintf(
            <<<'SQL'
                SELECT
                    c.id,
                    c.ciutat,
                    c.descripcio,
                    c.pais_id,
                    c.created_at,
                    c.updated_at,
                    p.pais AS pais_nom
                FROM %1$s c
                INNER JOIN %2$s p ON p.id = c.pais_id
                ORDER BY c.ciutat ASC
                SQL,
            Tables::CIUTATS,
            Tables::PAISOS
        );

        $rows = $this->connection->fetchAllAssociative($sql);

        return array_map(
            fn (array $row): CiutatAmbPais => new CiutatAmbPais(
                ciutat: $this->map($row),
                pais: (string) $row['pais_nom']
            ),
            $rows
        );
    }

    /**
     * @param array<string, mixed> $row
     */
    private function map(array $row): Ciutat
    {
        return new Ciutat(
            id: new CiutatId((string) $row['id']),
            ciutat: (string) $row['ciutat'],
            descripcio: (string) $row['descripcio'],
            paisId: new PaisId((string) $row['pais_id']),
            createdAt: new \DateTimeImmutable(
                (string) $row['created_at']
            ),
            updatedAt: new \DateTimeImmutable(
                (string) $row['updated_at']
            ),
        );
    }
}
