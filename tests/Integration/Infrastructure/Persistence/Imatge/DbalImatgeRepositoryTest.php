<?php

declare(strict_types=1);

namespace Tests\Integration\Infrastructure\Persistence\Imatge;

use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Infrastructure\Persistence\Imatge\DbalImatgeRepository;
use Doctrine\DBAL\Connection;
use PHPUnit\Framework\Attributes\CoversClass;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

#[CoversClass(DbalImatgeRepository::class)]
final class DbalImatgeRepositoryTest extends KernelTestCase
{
    private Connection $connection;

    private DbalImatgeRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->connection = static::getContainer()->get(Connection::class);

        $this->repository = new DbalImatgeRepository(
            $this->connection,
        );
    }

    public function testCreatePersisteixUnaImatge(): void
    {
        $imatge = $this->crearImatge();

        $this->repository->create($imatge);

        $row = $this->connection->fetchAssociative(
            'SELECT * FROM db_img WHERE id = :id',
            ['id' => $imatge->id()->value()],
        );

        self::assertIsArray($row);
        self::assertSame($imatge->id()->value(), $row['id']);
        self::assertSame('Barcelona', $row['imatge']);
        self::assertSame($imatge->fitxer(), $row['fitxer']);
        self::assertSame('jpg', $row['extension']);
        self::assertSame('persona', $row['tipus']);
        self::assertSame('2026-01-15 12:30:00', $row['dataImatge']);
        self::assertNull($row['any']);
        self::assertSame('2026-01-01', $row['dateCreated']);
        self::assertNull($row['dateModified']);
    }

    public function testFindByIdRetornaUnaImatge(): void
    {
        $imatge = $this->crearImatge();

        $this->repository->create($imatge);

        $resultat = $this->repository->findById($imatge->id());

        self::assertInstanceOf(Imatge::class, $resultat);
        self::assertSame(
            $imatge->id()->toString(),
            $resultat->id()->toString(),
        );
        self::assertSame('Barcelona', $resultat->imatge());
        self::assertSame($imatge->fitxer(), $resultat->fitxer());
        self::assertSame('jpg', $resultat->extension());
        self::assertSame(ImatgeTipus::Persona, $resultat->tipus());
        self::assertSame(
            '2026-01-15 12:30:00',
            $resultat->dataImatge()?->format('Y-m-d H:i:s'),
        );
        self::assertNull($resultat->any());
        self::assertSame(
            '2026-01-01',
            $resultat->dateCreated()->format('Y-m-d'),
        );
        self::assertNull($resultat->dateModified());
    }

    public function testFindByIdRetornaNullQuanLaImatgeNoExisteix(): void
    {
        $id = ImatgeId::fromString(Uuid::uuid7()->toString());

        $resultat = $this->repository->findById($id);

        self::assertNull($resultat);
    }

    public function testCreatePersisteixUnaImatgeAmbAnySenseDataImatge(): void
    {
        $imatge = $this->crearImatge(
            dataImatge: null,
            any: 1939,
        );

        $this->repository->create($imatge);

        $resultat = $this->repository->findById($imatge->id());

        self::assertInstanceOf(Imatge::class, $resultat);
        self::assertNull($resultat->dataImatge());
        self::assertSame(1939, $resultat->any());
    }

    public function testUpdateActualitzaLesDadesDUnaImatge(): void
    {
        $imatge = $this->crearImatge();

        $this->repository->create($imatge);

        $dataModificacio = new \DateTimeImmutable('2026-02-20');

        $imatgeActualitzada = new Imatge(
            id: $imatge->id(),
            fitxer: $imatge->fitxer(),
            imatge: 'Barcelona actualitzada',
            extension: 'png',
            tipus: ImatgeTipus::Blog,
            dataImatge: null,
            any: 1939,
            dateCreated: $imatge->dateCreated(),
            dateModified: $dataModificacio,
        );

        $this->repository->update($imatgeActualitzada);

        $resultat = $this->repository->findById($imatge->id());

        self::assertInstanceOf(Imatge::class, $resultat);
        self::assertSame('Barcelona actualitzada', $resultat->imatge());
        self::assertSame($imatge->fitxer(), $resultat->fitxer());
        self::assertSame('png', $resultat->extension());
        self::assertSame(ImatgeTipus::Blog, $resultat->tipus());
        self::assertNull($resultat->dataImatge());
        self::assertSame(1939, $resultat->any());
        self::assertSame(
            $imatge->dateCreated()->format('Y-m-d'),
            $resultat->dateCreated()->format('Y-m-d'),
        );
        self::assertSame(
            '2026-02-20',
            $resultat->dateModified()?->format('Y-m-d'),
        );
    }

    public function testUpdateNoModificaElNomDelFitxer(): void
    {
        $imatge = $this->crearImatge();

        $this->repository->create($imatge);

        $imatgeActualitzada = new Imatge(
            id: $imatge->id(),
            fitxer: $imatge->fitxer(),
            imatge: 'Barcelona actualitzada',
            extension: 'png',
            tipus: ImatgeTipus::Blog,
            dataImatge: null,
            any: 1939,
            dateCreated: $imatge->dateCreated(),
            dateModified: new \DateTimeImmutable('2026-02-20'),
        );

        $this->repository->update($imatgeActualitzada);

        $row = $this->connection->fetchAssociative(
            'SELECT fitxer FROM db_img WHERE id = :id',
            ['id' => $imatge->id()->value()],
        );

        self::assertIsArray($row);
        self::assertSame($imatge->fitxer(), $row['fitxer']);
    }

    public function testExisteixFitxerDinsDelMateixTipus(): void
    {
        $imatge = $this->crearImatge();

        $this->repository->create($imatge);

        self::assertTrue(
            $this->repository->existsByFitxerAndTipus(
                $imatge->fitxer(),
                $imatge->tipus(),
            ),
        );
    }

    public function testNoExisteixFitxerDinsDUnAltreTipus(): void
    {
        $imatge = $this->crearImatge();

        $this->repository->create($imatge);

        self::assertFalse(
            $this->repository->existsByFitxerAndTipus(
                $imatge->fitxer(),
                ImatgeTipus::HistoriaImatge,
            ),
        );
    }

    public function testDeleteEliminaUnaImatge(): void
    {
        $imatge = $this->crearImatge();

        $this->repository->create($imatge);

        $this->repository->delete($imatge->id());

        self::assertNull(
            $this->repository->findById($imatge->id()),
        );
    }

    private function crearImatge(
        ?\DateTimeImmutable $dataImatge = null,
        ?int $any = null,
    ): Imatge {
        if (null === $dataImatge && null === $any) {
            $dataImatge = new \DateTimeImmutable(
                '2026-01-15 12:30:00',
            );
        }

        $uuid = Uuid::uuid7();

        return new Imatge(
            id: ImatgeId::fromString($uuid->toString()),
            fitxer: 'barcelona-'.$uuid->getHex(),
            imatge: 'Barcelona',
            extension: 'jpg',
            tipus: ImatgeTipus::Persona,
            dataImatge: $dataImatge,
            any: $any,
            dateCreated: new \DateTimeImmutable('2026-01-01'),
        );
    }
}
