<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Usuari;

use App\Domain\Usuari\Entity\Usuari;
use App\Domain\Usuari\Enum\UserRole;
use App\Domain\Usuari\Repository\UsuariRepository;
use App\Domain\Usuari\ValueObject\Email;
use App\Domain\Usuari\ValueObject\Password;
use App\Domain\Usuari\ValueObject\UserId;
use App\Domain\Usuari\ValueObject\UsuariImgId;
use App\Infrastructure\Persistence\Database\Tables;
use Doctrine\DBAL\Connection;

final class DbalUsuariRepository implements UsuariRepository
{
    public function __construct(
        private readonly Connection $connection,
    ) {}

    public function save(Usuari $usuari): void
    {
        $this->connection->insert(Tables::USUARIS, [
            'id' => $usuari->id()->value(),
            'email' => $usuari->email()->value(),
            'password' => $usuari->password()->hash(),
            'nom' => $usuari->nom(),
            'cognom' => $usuari->cognom(),
            'role' => $usuari->role()->value,
            'isActive' => (int) $usuari->isActive(),
            'usuari_img_id' => $usuari->usuariImgId()?->value(),
            'dateCreated' => $usuari->dateCreated()->format('Y-m-d H:i:s'),
            'lastLoginAt' => $usuari->lastLoginAt()?->format('Y-m-d H:i:s'),
            'updatedAt' => $usuari->updatedAt()?->format('Y-m-d H:i:s'),
            'deletedAt' => $usuari->deletedAt()?->format('Y-m-d H:i:s'),
        ]);
    }

    public function findById(UserId $id): ?Usuari
    {
        $sql = sprintf(
            <<<'SQL'
                SELECT *
                FROM %s
                WHERE id = :id
                  AND deletedAt IS NULL
                SQL,
            Tables::USUARIS
        );

        $row = $this->connection->fetchAssociative(
            $sql,
            ['id' => $id->value()]
        );

        return false !== $row ? $this->map($row) : null;
    }

    public function findByEmail(Email $email): ?Usuari
    {
        $sql = sprintf(
            <<<'SQL'
                SELECT *
                FROM %s
                WHERE email = :email
                  AND deletedAt IS NULL
                SQL,
            Tables::USUARIS
        );

        $row = $this->connection->fetchAssociative(
            $sql,
            ['email' => $email->value()]
        );

        return false !== $row ? $this->map($row) : null;
    }

    public function delete(UserId $id): void
    {
        $this->connection->update(
            Tables::USUARIS,
            [
                'deletedAt' => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
            ],
            [
                'id' => $id->value(),
            ]
        );
    }

    /**
     * @param array<string, mixed> $row
     */
    private function map(array $row): Usuari
    {
        return new Usuari(
            id: new UserId((string) $row['id']),
            email: new Email((string) $row['email']),
            password: Password::fromHash((string) $row['password']),
            nom: (string) $row['nom'],
            cognom: (string) $row['cognom'],
            role: UserRole::from((string) $row['role']),
            isActive: (bool) $row['isActive'],
            usuariImgId: null !== $row['usuari_img_id']
                ? new UsuariImgId((string) $row['usuari_img_id'])
                : null,
            dateCreated: new \DateTimeImmutable((string) $row['dateCreated']),
            lastLoginAt: null !== $row['lastLoginAt']
                ? new \DateTimeImmutable((string) $row['lastLoginAt'])
                : null,
            updatedAt: null !== $row['updatedAt']
                ? new \DateTimeImmutable((string) $row['updatedAt'])
                : null,
            deletedAt: null !== $row['deletedAt']
                ? new \DateTimeImmutable((string) $row['deletedAt'])
                : null,
        );
    }
}
