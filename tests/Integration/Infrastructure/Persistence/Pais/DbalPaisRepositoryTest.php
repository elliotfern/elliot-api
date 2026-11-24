<?php

declare(strict_types=1);

namespace App\Tests\Integration\Infrastructure\Persistence\Pais;

use App\Domain\Pais\Entity\Pais;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Pais\ValueObject\PaisId;
use App\Tests\Integration\IntegrationTestCase;
use Ramsey\Uuid\Uuid;

final class DbalPaisRepositoryTest extends IntegrationTestCase
{
    private PaisRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $repository = static::getContainer()->get(PaisRepository::class);

        self::assertInstanceOf(PaisRepository::class, $repository);

        $this->repository = $repository;
    }

    public function testCreateAndFindById(): void
    {
        $pais = $this->crearPais('País de prueba');

        $this->repository->create($pais);

        $resultado = $this->repository->findById($pais->id());

        self::assertNotNull($resultado);
        self::assertSame('País de prueba', $resultado->pais());
        self::assertSame(
            $pais->id()->toString(),
            $resultado->id()->toString()
        );
        self::assertSame(
            $pais->createdAt()->format('Y-m-d H:i:s'),
            $resultado->createdAt()->format('Y-m-d H:i:s')
        );
        self::assertSame(
            $pais->updatedAt()->format('Y-m-d H:i:s'),
            $resultado->updatedAt()->format('Y-m-d H:i:s')
        );
    }

    public function testFindByIdReturnsNullWhenCountryDoesNotExist(): void
    {
        $id = PaisId::fromString(Uuid::uuid7()->toString());

        self::assertNull($this->repository->findById($id));
    }

    public function testUpdate(): void
    {
        $pais = $this->crearPais('Nombre inicial');

        $this->repository->create($pais);

        $pais->rename('Nombre actualizado');

        $this->repository->update($pais);

        $resultado = $this->repository->findById($pais->id());

        self::assertNotNull($resultado);
        self::assertSame('Nombre actualizado', $resultado->pais());
        self::assertSame(
            $pais->id()->toString(),
            $resultado->id()->toString()
        );
        self::assertSame(
            $pais->createdAt()->format('Y-m-d H:i:s'),
            $resultado->createdAt()->format('Y-m-d H:i:s')
        );
        self::assertSame(
            $pais->updatedAt()->format('Y-m-d H:i:s'),
            $resultado->updatedAt()->format('Y-m-d H:i:s')
        );
    }

    public function testDelete(): void
    {
        $pais = $this->crearPais('País para eliminar');

        $this->repository->create($pais);
        $this->repository->delete($pais->id());

        self::assertNull(
            $this->repository->findById($pais->id())
        );
    }

    public function testFindAllReturnsCountriesOrderedByName(): void
    {
        $paisZ = $this->crearPais('ZZ País de prueba');
        $paisA = $this->crearPais('AA País de prueba');

        $this->repository->create($paisZ);
        $this->repository->create($paisA);

        $paises = $this->repository->findAll();

        $ids = array_map(
            static fn(Pais $pais): string => $pais->id()->toString(),
            $paises
        );

        $posicionA = array_search(
            $paisA->id()->toString(),
            $ids,
            true
        );

        $posicionZ = array_search(
            $paisZ->id()->toString(),
            $ids,
            true
        );

        self::assertNotFalse($posicionA);
        self::assertNotFalse($posicionZ);
        self::assertLessThan($posicionZ, $posicionA);
    }

    public function testFindAllReturnsAnArray(): void
    {
        $paises = $this->repository->findAll();

        self::assertIsArray($paises);
    }

    private function crearPais(string $nombre): Pais
    {
        $ahora = new \DateTimeImmutable();

        return new Pais(
            id: PaisId::fromString(Uuid::uuid7()->toString()),
            pais: $nombre,
            createdAt: $ahora,
            updatedAt: $ahora,
        );
    }
}
