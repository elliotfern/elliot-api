<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Persona;

use App\Application\Shared\UuidGenerator;
use App\Domain\Persona\Entity\PersonaGrup;
use App\Domain\Persona\Repository\PersonaGrupRepository;
use App\Domain\Persona\ValueObject\PersonaGrupId;
use App\Domain\Persona\ValueObject\PersonaUuid;
use App\Infrastructure\Persistence\Database\Tables;
use Doctrine\DBAL\Connection;

final readonly class DbalPersonaGrupRepository implements PersonaGrupRepository
{
    public function __construct(
        private Connection $connection,
        private UuidGenerator $uuidGenerator,
    ) {}

    /**
     * @return list<PersonaGrup>
     */
    public function findAll(): array
    {
        $rows = $this->connection->fetchAllAssociative(
            sprintf(
                'SELECT id, grup_ca FROM %s ORDER BY grup_ca ASC',
                Tables::PERSONES_GRUPS,
            ),
        );

        return array_map(
            static fn (array $row): PersonaGrup => self::map($row),
            $rows,
        );
    }

    public function findById(PersonaGrupId $id): ?PersonaGrup
    {
        $row = $this->connection->fetchAssociative(
            sprintf(
                'SELECT id, grup_ca FROM %s WHERE id = ?',
                Tables::PERSONES_GRUPS,
            ),
            [$id->toBytes()],
        );

        if (false === $row) {
            return null;
        }

        return self::map($row);
    }

    /**
     * @return list<PersonaGrup>
     */
    public function findByPersonaId(PersonaUuid $personaId): array
    {
        $rows = $this->connection->fetchAllAssociative(
            sprintf(
                'SELECT g.id, g.grup_ca
                FROM %s r
                INNER JOIN %s g ON g.id = r.grup_id
                WHERE r.persona_id = ?
                ORDER BY g.grup_ca ASC',
                Tables::PERSONES_GRUPS_RELACIONS,
                Tables::PERSONES_GRUPS,
            ),
            [$personaId->toBytes()],
        );

        return array_map(
            static fn (array $row): PersonaGrup => self::map($row),
            $rows,
        );
    }

    /**
     * @param list<PersonaUuid> $personaIds
     *
     * @return array<string, list<PersonaGrup>>
     */
    public function findByPersonaIds(array $personaIds): array
    {
        $result = [];
        $uniqueIds = [];

        foreach ($personaIds as $personaId) {
            $id = $personaId->toString();

            $result[$id] = [];
            $uniqueIds[$id] = $personaId->toBytes();
        }

        if ([] === $uniqueIds) {
            return $result;
        }

        $placeholders = implode(
            ', ',
            array_fill(0, count($uniqueIds), '?'),
        );

        $rows = $this->connection->fetchAllAssociative(
            sprintf(
                'SELECT r.persona_id, g.id, g.grup_ca
                FROM %s r
                INNER JOIN %s g ON g.id = r.grup_id
                WHERE r.persona_id IN (%s)
                ORDER BY g.grup_ca ASC',
                Tables::PERSONES_GRUPS_RELACIONS,
                Tables::PERSONES_GRUPS,
                $placeholders,
            ),
            array_values($uniqueIds),
        );

        foreach ($rows as $row) {
            $personaId = PersonaUuid::fromBytes($row['persona_id'])->toString();

            $result[$personaId][] = self::map($row);
        }

        return $result;
    }

    /**
     * @param list<PersonaGrupId> $grupIds
     */
    public function existsAll(array $grupIds): bool
    {
        $uniqueIds = [];

        foreach ($grupIds as $grupId) {
            $uniqueIds[$grupId->toString()] = $grupId->toBytes();
        }

        if ([] === $uniqueIds) {
            return true;
        }

        $placeholders = implode(
            ', ',
            array_fill(0, count($uniqueIds), '?'),
        );

        $count = $this->connection->fetchOne(
            sprintf(
                'SELECT COUNT(*)
                FROM %s
                WHERE id IN (%s)',
                Tables::PERSONES_GRUPS,
                $placeholders,
            ),
            array_values($uniqueIds),
        );

        return (int) $count === count($uniqueIds);
    }

    /**
     * @param list<PersonaGrupId> $grupIds
     */
    public function replaceForPersona(
        PersonaUuid $personaId,
        array $grupIds,
    ): void {
        $this->connection->delete(
            Tables::PERSONES_GRUPS_RELACIONS,
            ['persona_id' => $personaId->toBytes()],
        );

        $uniqueIds = [];

        foreach ($grupIds as $grupId) {
            $uniqueIds[$grupId->toString()] = $grupId;
        }

        foreach ($uniqueIds as $grupId) {
            $this->connection->insert(
                Tables::PERSONES_GRUPS_RELACIONS,
                [
                    'id' => $this->uuidGenerator->generateBinary(),
                    'persona_id' => $personaId->toBytes(),
                    'grup_id' => $grupId->toBytes(),
                ],
            );
        }
    }

    /**
     * @param array<string, mixed> $row
     */
    private static function map(array $row): PersonaGrup
    {
        return new PersonaGrup(
            id: PersonaGrupId::fromBytes($row['id']),
            nom: (string) $row['grup_ca'],
        );
    }
}
