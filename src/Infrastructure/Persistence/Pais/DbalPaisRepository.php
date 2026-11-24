<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Pais;

use App\Domain\Pais\Entity\Pais;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Pais\ValueObject\PaisId;
use Doctrine\DBAL\Connection;

final class DbalPaisRepository implements PaisRepository
{
    public function __construct(
        private readonly Connection $connection
    ) {}

    public function create(Pais $pais): void
    {
        $this->connection->insert('db_geo_paisos', [
            'id' => $pais->id()->value(),
            'pais' => $pais->pais(),
            'created_at' => $pais->createdAt()->format('Y-m-d H:i:s'),
            'updated_at' => $pais->updatedAt()->format('Y-m-d H:i:s'),
        ]);
    }

    public function update(Pais $pais): void
    {
        $this->connection->update(
            'db_geo_paisos',
            [
                'pais' => $pais->pais(),
                'updated_at' => $pais->updatedAt()->format('Y-m-d H:i:s'),
            ],
            [
                'id' => $pais->id()->value(),
            ]
        );
    }

    public function delete(PaisId $id): void
    {
        $this->connection->delete(
            'db_geo_paisos',
            [
                'id' => $id->value(),
            ]
        );
    }

    public function findById(PaisId $id): ?Pais
    {
        $row = $this->connection->fetchAssociative(
            <<<'SQL'
                SELECT id, pais, created_at, updated_at
                FROM db_geo_paisos
                WHERE id = :id
                SQL,
            [
                'id' => $id->value(),
            ]
        );

        return $row !== false ? $this->map($row) : null;
    }

    /**
     * @return list<Pais>
     */
    public function findAll(): array
    {
        $rows = $this->connection->fetchAllAssociative(
            <<<'SQL'
                SELECT id, pais, created_at, updated_at
                FROM db_geo_paisos
                ORDER BY pais ASC
                SQL
        );

        return array_map(
            fn(array $row): Pais => $this->map($row),
            $rows
        );
    }

    /**
     * @param array<string, mixed> $row
     */
    private function map(array $row): Pais
    {
        return new Pais(
            id: new PaisId((string) $row['id']),
            pais: (string) $row['pais'],
            createdAt: new \DateTimeImmutable(
                (string) $row['created_at']
            ),
            updatedAt: new \DateTimeImmutable(
                (string) $row['updated_at']
            ),
        );
    }
}
