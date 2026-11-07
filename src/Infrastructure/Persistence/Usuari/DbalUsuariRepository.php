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
use Doctrine\DBAL\Connection;

final class DbalUsuariRepository implements UsuariRepository
{
    public function __construct(
        private readonly Connection $connection
    ) {}

    public function save(Usuari $usuari): void
    {
        $this->connection->insert('db_usuaris', [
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
        $row = $this->connection->fetchAssociative(
            <<<'SQL'
                SELECT *
                FROM db_usuaris
                WHERE id = :id
                  AND deletedAt IS NULL
                SQL,
            ['id' => $id->value()]
        );

        return $row !== false ? $this->map($row) : null;
    }

    public function findByEmail(Email $email): ?Usuari
    {
        $row = $this->connection->fetchAssociative(
            <<<'SQL'
                SELECT *
                FROM db_usuaris
                WHERE email = :email
                  AND deletedAt IS NULL
                SQL,
            ['email' => $email->value()]
        );

        return $row !== false ? $this->map($row) : null;
    }

    public function delete(UserId $id): void
    {
        $this->connection->update(
            'db_usuaris',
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
            id: new UserId($row['id']),
            email: new Email($row['email']),
            password: Password::fromHash($row['password']),
            nom: $row['nom'],
            cognom: $row['cognom'],
            role: UserRole::from($row['role']),
            isActive: (bool) $row['isActive'],
            usuariImgId: $row['usuari_img_id'] !== null
                ? new UsuariImgId($row['usuari_img_id'])
                : null,
            dateCreated: new \DateTimeImmutable($row['dateCreated']),
            lastLoginAt: $row['lastLoginAt'] !== null
                ? new \DateTimeImmutable($row['lastLoginAt'])
                : null,
            updatedAt: $row['updatedAt'] !== null
                ? new \DateTimeImmutable($row['updatedAt'])
                : null,
            deletedAt: $row['deletedAt'] !== null
                ? new \DateTimeImmutable($row['deletedAt'])
                : null,
        );
    }
}
