<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Pais;

use App\Domain\Pais\Entity\Pais;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Pais\ValueObject\PaisId;
use App\Infrastructure\Persistence\Database\Tables;
use Doctrine\DBAL\Connection;

final class DbalPaisRepository implements PaisRepository
{
    public function __construct(
        private readonly Connection $connection,
    ) {}

    public function create(Pais $pais): void
    {
        $this->connection->insert(Tables::PAISOS, [
            'id' => $pais->id()->value(),
            'pais' => $pais->pais(),
            'created_at' => $pais->createdAt()->format('Y-m-d H:i:s'),
            'updated_at' => $pais->updatedAt()->format('Y-m-d H:i:s'),
        ]);
    }

    public function update(Pais $pais): void
    {
        $this->connection->update(
            Tables::PAISOS,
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
            Tables::PAISOS,
            [
                'id' => $id->value(),
            ]
        );
    }

    public function findById(PaisId $id): ?Pais
    {
        $sql = sprintf(
            <<<'SQL'
                SELECT
                    id,
                    pais,
                    created_at,
                    updated_at
                FROM %s
                WHERE id = :id
                SQL,
            Tables::PAISOS
        );

        $row = $this->connection->fetchAssociative(
            $sql,
            [
                'id' => $id->value(),
            ]
        );

        return false !== $row ? $this->map($row) : null;
    }

    /**
     * @return list<Pais>
     */
    public function findAll(): array
    {
        $sql = sprintf(
            <<<'SQL'
                SELECT
                    id,
                    pais,
                    created_at,
                    updated_at
                FROM %s
                ORDER BY pais ASC
                SQL,
            Tables::PAISOS
        );

        $rows = $this->connection->fetchAllAssociative($sql);

        return array_map(
            fn (array $row): Pais => $this->map($row),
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
