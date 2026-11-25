<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Ciutat;

use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Ciutat\Repository\CiutatRepository;
use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Pais\ValueObject\PaisId;
use App\Domain\Ciutat\ReadModel\CiutatAmbPais;
use Doctrine\DBAL\Connection;

final class DbalCiutatRepository implements CiutatRepository
{
    public function __construct(
        private readonly Connection $connection
    ) {}

    public function create(Ciutat $ciutat): void
    {
        $this->connection->insert('db_geo_ciutats', [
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
            'db_geo_ciutats',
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
            'db_geo_ciutats',
            [
                'id' => $id->value(),
            ]
        );
    }

    public function findById(CiutatId $id): ?Ciutat
    {
        $row = $this->connection->fetchAssociative(
            <<<'SQL'
                SELECT id, ciutat, descripcio, pais_id, created_at, updated_at
                FROM db_geo_ciutats
                WHERE id = :id
                SQL,
            [
                'id' => $id->value(),
            ]
        );

        return $row !== false ? $this->map($row) : null;
    }

    /**
     * @return list<Ciutat>
     */
    public function findAll(): array
    {
        $rows = $this->connection->fetchAllAssociative(
            <<<'SQL'
                SELECT id, ciutat, descripcio, pais_id, created_at, updated_at
                FROM db_geo_ciutats
                ORDER BY ciutat ASC
                SQL
        );

        return array_map(
            fn(array $row): Ciutat => $this->map($row),
            $rows
        );
    }

    /**
     * @return list<Ciutat>
     */
    public function findByPaisId(PaisId $paisId): array
    {
        $rows = $this->connection->fetchAllAssociative(
            <<<'SQL'
                SELECT id, ciutat, descripcio, pais_id, created_at, updated_at
                FROM db_geo_ciutats
                WHERE pais_id = :paisId
                ORDER BY ciutat ASC
                SQL,
            [
                'paisId' => $paisId->value(),
            ]
        );

        return array_map(
            fn(array $row): Ciutat => $this->map($row),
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

    /**
     * @return list<CiutatAmbPais>
     */
    public function findAllAmbPais(): array
    {
        $rows = $this->connection->fetchAllAssociative(
            <<<'SQL'
            SELECT
                c.id,
                c.ciutat,
                c.descripcio,
                c.pais_id,
                c.created_at,
                c.updated_at,
                p.pais AS pais_nom
            FROM db_geo_ciutats c
            INNER JOIN db_geo_paisos p ON p.id = c.pais_id
            ORDER BY c.ciutat ASC
            SQL
        );

        return array_map(
            fn(array $row): CiutatAmbPais => new CiutatAmbPais(
                ciutat: $this->map($row),
                pais: (string) $row['pais_nom'],
            ),
            $rows
        );
    }
}
