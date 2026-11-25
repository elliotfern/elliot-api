<?php

declare(strict_types=1);

namespace App\Tests\Integration\Infrastructure\Persistence\Ciutat;

use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Pais\ValueObject\PaisId;
use App\Infrastructure\Persistence\Ciutat\DbalCiutatRepository;
use Doctrine\DBAL\Connection;
use PHPUnit\Framework\Attributes\CoversClass;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

#[CoversClass(DbalCiutatRepository::class)]
final class DbalCiutatRepositoryTest extends KernelTestCase
{
    private Connection $connection;

    private DbalCiutatRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->connection = static::getContainer()->get(Connection::class);
        $this->repository = static::getContainer()->get(
            DbalCiutatRepository::class
        );
    }

    public function testCreatePersisteixUnaCiutat(): void
    {
        $paisId = $this->crearPais();

        $ciutat = $this->crearCiutat($paisId);

        $this->repository->create($ciutat);

        $row = $this->connection->fetchAssociative(
            'SELECT * FROM db_geo_ciutats WHERE id = :id',
            ['id' => $ciutat->id()->value()]
        );

        self::assertIsArray($row);
        self::assertSame($ciutat->id()->value(), $row['id']);
        self::assertSame('Barcelona', $row['ciutat']);
        self::assertSame('Capital de Catalunya', $row['descripcio']);
        self::assertSame($paisId->value(), $row['pais_id']);
        self::assertSame(
            $ciutat->createdAt()->format('Y-m-d H:i:s'),
            $row['created_at']
        );
        self::assertSame(
            $ciutat->updatedAt()->format('Y-m-d H:i:s'),
            $row['updated_at']
        );
    }

    public function testFindByIdRetornaUnaCiutat(): void
    {
        $paisId = $this->crearPais();

        $ciutat = $this->crearCiutat($paisId);

        $this->repository->create($ciutat);

        $resultat = $this->repository->findById($ciutat->id());

        self::assertInstanceOf(Ciutat::class, $resultat);
        self::assertSame(
            $ciutat->id()->toString(),
            $resultat->id()->toString()
        );
        self::assertSame('Barcelona', $resultat->ciutat());
        self::assertSame(
            'Capital de Catalunya',
            $resultat->descripcio()
        );
        self::assertSame(
            $paisId->toString(),
            $resultat->paisId()->toString()
        );
        self::assertSame(
            $ciutat->createdAt()->format('Y-m-d H:i:s'),
            $resultat->createdAt()->format('Y-m-d H:i:s')
        );
        self::assertSame(
            $ciutat->updatedAt()->format('Y-m-d H:i:s'),
            $resultat->updatedAt()->format('Y-m-d H:i:s')
        );
    }

    public function testFindByIdRetornaNullQuanLaCiutatNoExisteix(): void
    {
        $id = CiutatId::fromString(Uuid::uuid7()->toString());

        $resultat = $this->repository->findById($id);

        self::assertNull($resultat);
    }

    public function testUpdateActualitzaUnaCiutat(): void
    {
        $paisOriginalId = $this->crearPais();
        $paisNouId = $this->crearPais();

        $ciutat = $this->crearCiutat($paisOriginalId);
        $this->repository->create($ciutat);

        $novaData = new \DateTimeImmutable('2026-02-15 14:30:00');

        $ciutatActualitzada = new Ciutat(
            id: $ciutat->id(),
            ciutat: 'Girona',
            descripcio: 'Ciutat actualitzada',
            paisId: $paisNouId,
            createdAt: $ciutat->createdAt(),
            updatedAt: $novaData,
        );

        $this->repository->update($ciutatActualitzada);

        $resultat = $this->repository->findById($ciutat->id());

        self::assertInstanceOf(Ciutat::class, $resultat);
        self::assertSame('Girona', $resultat->ciutat());
        self::assertSame('Ciutat actualitzada', $resultat->descripcio());
        self::assertSame($paisNouId->toString(), $resultat->paisId()->toString());
        self::assertSame(
            $novaData->format('Y-m-d H:i:s'),
            $resultat->updatedAt()->format('Y-m-d H:i:s')
        );
    }

    public function testDeleteEliminaUnaCiutat(): void
    {
        $paisId = $this->crearPais();
        $ciutat = $this->crearCiutat($paisId);

        $this->repository->create($ciutat);
        $this->repository->delete($ciutat->id());

        self::assertNull(
            $this->repository->findById($ciutat->id())
        );
    }

    public function testFindAllRetornaLesCiutats(): void
    {
        $paisId = $this->crearPais();

        $ciutatBarcelona = $this->crearCiutat($paisId);

        $ciutatGirona = new Ciutat(
            id: CiutatId::fromString(Uuid::uuid7()->toString()),
            ciutat: 'Girona',
            descripcio: 'Ciutat de Girona',
            paisId: $paisId,
            createdAt: new \DateTimeImmutable('2026-01-15 12:30:00'),
            updatedAt: new \DateTimeImmutable('2026-01-15 12:30:00'),
        );

        $this->repository->create($ciutatBarcelona);
        $this->repository->create($ciutatGirona);

        $resultats = $this->repository->findAll();

        $ids = array_map(
            static fn(Ciutat $ciutat): string => $ciutat->id()->toString(),
            $resultats
        );

        self::assertContains($ciutatBarcelona->id()->toString(), $ids);
        self::assertContains($ciutatGirona->id()->toString(), $ids);
    }

    public function testFindByPaisIdRetornaNomésLesCiutatsDelPais(): void
    {
        $paisId = $this->crearPais();
        $altrePaisId = $this->crearPais();

        $ciutatBarcelona = $this->crearCiutat($paisId);
        $ciutatMadrid = new Ciutat(
            id: CiutatId::fromString(Uuid::uuid7()->toString()),
            ciutat: 'Madrid',
            descripcio: 'Capital d’Espanya',
            paisId: $paisId,
            createdAt: new \DateTimeImmutable('2026-01-15 12:30:00'),
            updatedAt: new \DateTimeImmutable('2026-01-15 12:30:00'),
        );

        $ciutatParis = new Ciutat(
            id: CiutatId::fromString(Uuid::uuid7()->toString()),
            ciutat: 'Paris',
            descripcio: 'Capital de França',
            paisId: $altrePaisId,
            createdAt: new \DateTimeImmutable('2026-01-15 12:30:00'),
            updatedAt: new \DateTimeImmutable('2026-01-15 12:30:00'),
        );

        $this->repository->create($ciutatBarcelona);
        $this->repository->create($ciutatMadrid);
        $this->repository->create($ciutatParis);

        $resultats = $this->repository->findByPaisId($paisId);

        $ids = array_map(
            static fn(Ciutat $ciutat): string => $ciutat->id()->toString(),
            $resultats
        );

        self::assertCount(2, $resultats);
        self::assertContains($ciutatBarcelona->id()->toString(), $ids);
        self::assertContains($ciutatMadrid->id()->toString(), $ids);
        self::assertNotContains($ciutatParis->id()->toString(), $ids);
    }

    public function testFindAllAmbPaisRetornaLesCiutatsAmbElNomDelPais(): void
    {
        $paisId = $this->crearPais();
        $ciutat = $this->crearCiutat($paisId);

        $this->repository->create($ciutat);

        $resultats = $this->repository->findAllAmbPais();

        $resultat = null;

        foreach ($resultats as $item) {
            if ($item->ciutat->id()->toString() === $ciutat->id()->toString()) {
                $resultat = $item;
                break;
            }
        }

        self::assertNotNull($resultat);
        self::assertSame('Barcelona', $resultat->ciutat->ciutat());
        self::assertSame('Espanya', $resultat->pais);
    }

    private function crearPais(): PaisId
    {
        $id = PaisId::fromString(Uuid::uuid7()->toString());

        $this->connection->insert('db_geo_paisos', [
            'id' => $id->value(),
            'pais' => 'Espanya',
            'created_at' => '2026-01-01 10:00:00',
            'updated_at' => '2026-01-01 10:00:00',
        ]);

        return $id;
    }

    private function crearCiutat(PaisId $paisId): Ciutat
    {
        $id = CiutatId::fromString(Uuid::uuid7()->toString());

        $data = new \DateTimeImmutable('2026-01-15 12:30:00');

        return new Ciutat(
            id: $id,
            ciutat: 'Barcelona',
            descripcio: 'Capital de Catalunya',
            paisId: $paisId,
            createdAt: $data,
            updatedAt: $data,
        );
    }
}
