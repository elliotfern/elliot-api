<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Imatge;

use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\Repository\ImatgeRepository;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Infrastructure\Persistence\Database\Tables;
use Doctrine\DBAL\Connection;

final readonly class DbalImatgeRepository implements ImatgeRepository
{
    public function __construct(
        private Connection $connection,
    ) {}

    public function create(Imatge $imatge): void
    {
        $this->connection->insert(Tables::IMATGES, [
            'id' => $imatge->id()->value(),
            'imatge' => $imatge->imatge(),
            'fitxer' => $imatge->fitxer(),
            'extension' => $imatge->extension(),
            'tipus' => $imatge->tipus()->value,
            'dataImatge' => $imatge->dataImatge()?->format('Y-m-d H:i:s'),
            'any' => $imatge->any(),
            'dateCreated' => $imatge->dateCreated()->format('Y-m-d'),
            'dateModified' => $imatge->dateModified()?->format('Y-m-d'),
        ]);
    }

    public function update(Imatge $imatge): void
    {
        $this->connection->update(
            Tables::IMATGES,
            [
                'imatge' => $imatge->imatge(),
                'extension' => $imatge->extension(),
                'tipus' => $imatge->tipus()->value,
                'dataImatge' => $imatge->dataImatge()?->format('Y-m-d H:i:s'),
                'any' => $imatge->any(),
                'dateModified' => $imatge->dateModified()?->format('Y-m-d'),
            ],
            [
                'id' => $imatge->id()->value(),
            ],
        );
    }

    public function delete(ImatgeId $id): void
    {
        $this->connection->delete(
            Tables::IMATGES,
            [
                'id' => $id->value(),
            ],
        );
    }

    public function findById(ImatgeId $id): ?Imatge
    {
        $row = $this->connection->fetchAssociative(
            sprintf(
                'SELECT
                    id,
                    imatge,
                    fitxer,
                    extension,
                    tipus,
                    dataImatge,
                    any,
                    dateCreated,
                    dateModified
                FROM %s
                WHERE id = ?',
                Tables::IMATGES,
            ),
            [$id->value()],
        );

        if (false === $row) {
            return null;
        }

        return $this->map($row);
    }

    public function existsByFitxerAndTipus(
        string $fitxer,
        ImatgeTipus $tipus,
    ): bool {
        return false !== $this->connection->fetchOne(
            sprintf(
                'SELECT 1 FROM %s WHERE fitxer = ? AND tipus = ? LIMIT 1',
                Tables::IMATGES,
            ),
            [$fitxer, $tipus->value],
        );
    }

    /**
     * @return list<Imatge>
     */
    public function findAllPaginated(int $limit, int $offset): array
    {
        $rows = $this->connection->fetchAllAssociative(
            sprintf(
                'SELECT
                id,
                imatge,
                fitxer,
                extension,
                tipus,
                dataImatge,
                any,
                dateCreated,
                dateModified
            FROM %s
            ORDER BY dateCreated DESC, id DESC
            LIMIT %d OFFSET %d',
                Tables::IMATGES,
                $limit,
                $offset,
            ),
        );

        $imatges = [];

        foreach ($rows as $row) {
            $imatges[] = $this->map($row);
        }

        return $imatges;
    }

    public function countAll(): int
    {
        return (int) $this->connection->fetchOne(
            sprintf(
                'SELECT COUNT(*) FROM %s',
                Tables::IMATGES,
            ),
        );
    }

    /**
     * @param array<string, mixed> $row
     */
    private function map(array $row): Imatge
    {
        return new Imatge(
            id: new ImatgeId((string) $row['id']),
            fitxer: (string) $row['fitxer'],
            imatge: (string) $row['imatge'],
            extension: (string) $row['extension'],
            tipus: ImatgeTipus::from((string) $row['tipus']),
            dataImatge: null !== $row['dataImatge']
                ? new \DateTimeImmutable((string) $row['dataImatge'])
                : null,
            any: null !== $row['any']
                ? (int) $row['any']
                : null,
            dateCreated: new \DateTimeImmutable((string) $row['dateCreated']),
            dateModified: null !== $row['dateModified']
                ? new \DateTimeImmutable((string) $row['dateModified'])
                : null,
        );
    }
}
