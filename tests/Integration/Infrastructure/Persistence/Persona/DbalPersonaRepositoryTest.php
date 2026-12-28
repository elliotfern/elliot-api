<?php

declare(strict_types=1);

namespace Tests\Integration\Infrastructure\Persistence\Persona;

use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Persona\Entity\Persona;
use App\Domain\Persona\Enum\Sexe;
use App\Domain\Persona\ValueObject\DataBiografica;
use App\Domain\Persona\ValueObject\PersonaUuid;
use App\Infrastructure\Persistence\Imatge\DbalImatgeRepository;
use App\Infrastructure\Persistence\Persona\DbalPersonaRepository;
use PHPUnit\Framework\Attributes\CoversClass;
use Ramsey\Uuid\Uuid;
use Tests\Integration\IntegrationTestCase;

#[CoversClass(DbalPersonaRepository::class)]
final class DbalPersonaRepositoryTest extends IntegrationTestCase
{
    private DbalPersonaRepository $repository;

    private DbalImatgeRepository $imatgeRepository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = new DbalPersonaRepository(
            $this->connection,
        );

        $this->imatgeRepository = new DbalImatgeRepository(
            $this->connection,
        );
    }

    public function testCreatePersisteixUnaPersona(): void
    {
        $persona = $this->crearPersona();

        $this->repository->create($persona);

        $row = $this->connection->fetchAssociative(
            'SELECT * FROM db_persones WHERE id = :id',
            ['id' => $persona->id()->toBytes()],
        );

        self::assertIsArray($row);
        self::assertSame($persona->id()->toBytes(), $row['id']);
        self::assertSame('Ada', $row['nom']);
        self::assertSame('Lovelace', $row['cognoms']);
        self::assertSame($persona->slug(), $row['slug']);
        self::assertSame('home', $row['sexe']);
        self::assertSame(1889, (int) $row['any_naixement']);
        self::assertSame(4, (int) $row['mes_naixement']);
        self::assertSame(15, (int) $row['dia_naixement']);
        self::assertSame(1926, (int) $row['any_defuncio']);
        self::assertSame(12, (int) $row['mes_defuncio']);
        self::assertSame(8, (int) $row['dia_defuncio']);
        self::assertSame($persona->imatgeId()->value(), $row['img_id']);
        self::assertSame('https://example.com', $row['web']);
        self::assertSame('Descripció de prova', $row['descripcio']);
        self::assertSame(
            '2026-01-10 09:30:00.123456',
            $row['created_at'],
        );
        self::assertSame(
            '2026-01-11 10:30:00.654321',
            $row['updated_at'],
        );
    }

    public function testFindByIdRetornaUnaPersona(): void
    {
        $persona = $this->crearPersona();

        $this->repository->create($persona);

        $resultat = $this->repository->findById($persona->id());

        self::assertInstanceOf(Persona::class, $resultat);
        self::assertSame(
            $persona->id()->toString(),
            $resultat->id()->toString(),
        );
        self::assertSame('Ada', $resultat->nom());
        self::assertSame('Lovelace', $resultat->cognoms());
        self::assertSame($persona->slug(), $resultat->slug());
        self::assertSame(Sexe::HOME, $resultat->sexe());

        self::assertSame(1889, $resultat->dataNaixement()->any());
        self::assertSame(4, $resultat->dataNaixement()->mes());
        self::assertSame(15, $resultat->dataNaixement()->dia());

        self::assertSame(1926, $resultat->dataDefuncio()->any());
        self::assertSame(12, $resultat->dataDefuncio()->mes());
        self::assertSame(8, $resultat->dataDefuncio()->dia());

        self::assertSame(
            $persona->imatgeId()->value(),
            $resultat->imatgeId()->value(),
        );

        self::assertSame('https://example.com', $resultat->web());
        self::assertSame('Descripció de prova', $resultat->descripcio());

        self::assertSame(
            '2026-01-10 09:30:00.123456',
            $resultat->createdAt()?->format('Y-m-d H:i:s.u'),
        );

        self::assertSame(
            '2026-01-11 10:30:00.654321',
            $resultat->updatedAt()?->format('Y-m-d H:i:s.u'),
        );
    }

    public function testFindByIdRetornaNullQuanLaPersonaNoExisteix(): void
    {
        $id = PersonaUuid::fromString(
            Uuid::uuid7()->toString(),
        );

        self::assertNull(
            $this->repository->findById($id),
        );
    }

    public function testFindBySlugRetornaUnaPersona(): void
    {
        $persona = $this->crearPersona();

        $this->repository->create($persona);

        $resultat = $this->repository->findBySlug(
            (string) $persona->slug(),
        );

        self::assertInstanceOf(Persona::class, $resultat);
        self::assertSame(
            $persona->id()->toString(),
            $resultat->id()->toString(),
        );
        self::assertSame($persona->slug(), $resultat->slug());
    }

    public function testFindBySlugRetornaNullQuanLaPersonaNoExisteix(): void
    {
        self::assertNull(
            $this->repository->findBySlug('persona-inexistent'),
        );
    }

    public function testUpdateActualitzaLesDadesDUnaPersona(): void
    {
        $persona = $this->crearPersona();

        $this->repository->create($persona);

        $persona->changeNom('Ada actualitzada');
        $persona->changeCognoms('Byron');
        $persona->changeSlug('ada-actualitzada');
        $persona->changeSexe(Sexe::DONA);
        $persona->changeDataNaixement(
            new DataBiografica(
                dia: 10,
                mes: 12,
                any: 1815,
            ),
        );
        $persona->changeDataDefuncio(
            new DataBiografica(
                dia: null,
                mes: null,
                any: 1852,
            ),
        );
        $persona->changeWeb('https://example.org');
        $persona->changeDescripcio('Descripció actualitzada');

        $this->repository->update($persona);

        $resultat = $this->repository->findById($persona->id());

        self::assertInstanceOf(Persona::class, $resultat);
        self::assertSame('Ada actualitzada', $resultat->nom());
        self::assertSame('Byron', $resultat->cognoms());
        self::assertSame('ada-actualitzada', $resultat->slug());
        self::assertSame(Sexe::DONA, $resultat->sexe());

        self::assertSame(1815, $resultat->dataNaixement()->any());
        self::assertSame(12, $resultat->dataNaixement()->mes());
        self::assertSame(10, $resultat->dataNaixement()->dia());

        self::assertSame(1852, $resultat->dataDefuncio()->any());
        self::assertNull($resultat->dataDefuncio()->mes());
        self::assertNull($resultat->dataDefuncio()->dia());

        self::assertSame('https://example.org', $resultat->web());
        self::assertSame(
            'Descripció actualitzada',
            $resultat->descripcio(),
        );

        self::assertSame(
            '2026-01-10 09:30:00.123456',
            $resultat->createdAt()?->format('Y-m-d H:i:s.u'),
        );

        self::assertNotNull($resultat->updatedAt());
    }

    public function testDeleteEliminaUnaPersona(): void
    {
        $persona = $this->crearPersona();

        $this->repository->create($persona);

        $this->repository->delete($persona->id());

        self::assertNull(
            $this->repository->findById($persona->id()),
        );
    }

    public function testFindAllPaginatedRetornaElLimitIndicat(): void
    {
        $persona1 = $this->crearPersona(nom: 'Persona A');
        $persona2 = $this->crearPersona(nom: 'Persona B');

        $this->repository->create($persona1);
        $this->repository->create($persona2);

        $resultat = $this->repository->findAllPaginated(1, 0);

        self::assertCount(1, $resultat);
    }

    public function testCountAllComptaLesPersones(): void
    {
        $totalInicial = $this->repository->countAll();

        $persona1 = $this->crearPersona(nom: 'Persona A');
        $persona2 = $this->crearPersona(nom: 'Persona B');

        $this->repository->create($persona1);
        $this->repository->create($persona2);

        self::assertSame(
            $totalInicial + 2,
            $this->repository->countAll(),
        );
    }

    private function crearPersona(
        string $nom = 'Ada',
        string $cognoms = 'Lovelace',
    ): Persona {
        $uuid = Uuid::uuid7();

        $imatge = $this->crearImatge();

        return new Persona(
            id: PersonaUuid::fromString($uuid->toString()),
            nom: $nom,
            cognoms: $cognoms,
            slug: 'persona-'.$uuid->getHex(),
            sexe: Sexe::HOME,
            dataNaixement: new DataBiografica(
                dia: 15,
                mes: 4,
                any: 1889,
            ),
            dataDefuncio: new DataBiografica(
                dia: 8,
                mes: 12,
                any: 1926,
            ),
            paisAutorId: null,
            imatgeId: $imatge->id(),
            ciutatNaixementId: null,
            ciutatDefuncioId: null,
            web: 'https://example.com',
            descripcio: 'Descripció de prova',
            createdAt: new \DateTimeImmutable(
                '2026-01-10 09:30:00.123456',
            ),
            updatedAt: new \DateTimeImmutable(
                '2026-01-11 10:30:00.654321',
            ),
        );
    }

    private function crearImatge(): Imatge
    {
        $uuid = Uuid::uuid7();

        $imatge = new Imatge(
            id: ImatgeId::fromString($uuid->toString()),
            fitxer: 'persona-test-'.$uuid->getHex(),
            imatge: 'Imatge de prova',
            extension: 'jpg',
            tipus: ImatgeTipus::Persona,
            dataImatge: new \DateTimeImmutable('2026-01-15 12:30:00'),
            any: null,
            dateCreated: new \DateTimeImmutable('2026-01-01'),
        );

        $this->imatgeRepository->create($imatge);

        return $imatge;
    }
}
