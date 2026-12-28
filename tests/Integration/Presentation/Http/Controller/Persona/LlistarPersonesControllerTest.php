<?php

declare(strict_types=1);

namespace Tests\Integration\Presentation\Http\Controller\Persona;

use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\Repository\ImatgeRepository;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Persona\Entity\Persona;
use App\Domain\Persona\Enum\Sexe;
use App\Domain\Persona\Repository\PersonaRepository;
use App\Domain\Persona\ValueObject\DataBiografica;
use App\Domain\Persona\ValueObject\PersonaUuid;
use Doctrine\DBAL\Connection;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

final class LlistarPersonesControllerTest extends WebTestCase
{
    private KernelBrowser $client;

    private Connection $connection;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = static::createClient();
        $this->client->disableReboot();

        $connection = static::getContainer()->get(Connection::class);

        self::assertInstanceOf(Connection::class, $connection);

        $databaseName = $connection->fetchOne('SELECT DATABASE()');

        self::assertSame(
            'epgylzqu_elliot_cat_test',
            $databaseName,
            'Los tests HTTP deben ejecutarse exclusivamente contra la base de datos de pruebas.',
        );

        $this->connection = $connection;
        $this->connection->beginTransaction();
    }

    protected function tearDown(): void
    {
        if (
            isset($this->connection)
            && $this->connection->isTransactionActive()
        ) {
            $this->connection->rollBack();
        }

        parent::tearDown();
    }

    public function testLlistarPersonesSenseJwtRetornaLlistatIPaginacio(): void
    {
        $imatgeId = $this->crearImatge();

        $this->crearPersona($imatgeId, 'Persona AAA', 'Cognoms A');
        $this->crearPersona($imatgeId, 'Persona MMM', 'Cognoms M');
        $this->crearPersona($imatgeId, 'Persona ZZZ', 'Cognoms Z');

        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/persones?page=1&limit=2',
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            200,
            $this->client->getResponse()->getStatusCode(),
            (string) $this->client->getResponse()->getContent(),
        );

        self::assertTrue($data['success']);

        $persones = $data['data']['persones'];
        $pagination = $data['meta']['pagination'];

        self::assertIsArray($persones);
        self::assertCount(2, $persones);

        self::assertSame(1, $pagination['page']);
        self::assertSame(2, $pagination['limit']);

        $total = (int) $this->connection->fetchOne(
            'SELECT COUNT(*) FROM db_persones',
        );

        self::assertSame($total, $pagination['total']);
        self::assertSame(
            (int) ceil($total / 2),
            $pagination['total_pages'],
        );

        $expectedIds = $this->obtenirIdsOrdenats(2, 0);

        self::assertSame(
            $expectedIds,
            array_column($persones, 'id'),
        );
    }

    public function testLlistarPersonesRetornaLaSegonaPagina(): void
    {
        $imatgeId = $this->crearImatge();

        $this->crearPersona($imatgeId, 'Persona paginació A', 'Test');
        $this->crearPersona($imatgeId, 'Persona paginació B', 'Test');
        $this->crearPersona($imatgeId, 'Persona paginació C', 'Test');

        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/persones?page=2&limit=2',
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            200,
            $this->client->getResponse()->getStatusCode(),
            (string) $this->client->getResponse()->getContent(),
        );

        self::assertTrue($data['success']);

        $persones = $data['data']['persones'];
        $pagination = $data['meta']['pagination'];

        self::assertIsArray($persones);
        self::assertNotEmpty($persones);
        self::assertLessThanOrEqual(2, count($persones));

        self::assertSame(2, $pagination['page']);
        self::assertSame(2, $pagination['limit']);

        $total = (int) $this->connection->fetchOne(
            'SELECT COUNT(*) FROM db_persones',
        );

        self::assertSame($total, $pagination['total']);
        self::assertSame(
            (int) ceil($total / 2),
            $pagination['total_pages'],
        );

        $expectedIds = $this->obtenirIdsOrdenats(2, 2);

        self::assertSame(
            $expectedIds,
            array_column($persones, 'id'),
        );
    }

    public function testLlistarPersonesAmbPaginaInvalidaRetorna400(): void
    {
        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/persones?page=0&limit=20',
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_BAD_REQUEST,
            $response->getStatusCode(),
        );

        self::assertFalse($data['success']);
        self::assertNull($data['data']);
    }

    public function testLlistarPersonesAmbLimitSuperiorAlMaximRetorna400(): void
    {
        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/persones?page=1&limit=101',
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_BAD_REQUEST,
            $response->getStatusCode(),
        );

        self::assertFalse($data['success']);
        self::assertNull($data['data']);
    }

    private function crearImatge(): string
    {
        $imatgeId = ImatgeId::fromString(
            Uuid::uuid7()->toString(),
        );

        $imatge = new Imatge(
            id: $imatgeId,
            fitxer: 'persona-test-'.$imatgeId->toString(),
            imatge: 'Imatge per a test de Persona',
            extension: 'jpg',
            tipus: ImatgeTipus::Persona,
            dataImatge: null,
            any: null,
            dateCreated: new \DateTimeImmutable('2026-01-01'),
        );

        $repository = static::getContainer()->get(
            ImatgeRepository::class,
        );

        self::assertInstanceOf(
            ImatgeRepository::class,
            $repository,
        );

        $repository->create($imatge);

        return $imatgeId->toString();
    }

    private function crearPersona(
        string $imatgeId,
        string $nom,
        string $cognoms,
    ): string {
        $personaId = PersonaUuid::fromString(
            Uuid::uuid7()->toString(),
        );

        $persona = new Persona(
            id: $personaId,
            nom: $nom,
            cognoms: $cognoms,
            slug: 'persona-llistat-'.$personaId->toString(),
            sexe: Sexe::DONA,
            dataNaixement: new DataBiografica(1, 1, 1980),
            dataDefuncio: new DataBiografica(null, null, null),
            paisAutorId: null,
            imatgeId: ImatgeId::fromString($imatgeId),
            ciutatNaixementId: null,
            ciutatDefuncioId: null,
            web: null,
            descripcio: null,
            createdAt: new \DateTimeImmutable('2026-01-01 10:00:00'),
            updatedAt: new \DateTimeImmutable('2026-01-01 10:00:00'),
        );

        $repository = static::getContainer()->get(
            PersonaRepository::class,
        );

        self::assertInstanceOf(
            PersonaRepository::class,
            $repository,
        );

        $repository->create($persona);

        return $personaId->toString();
    }

    /**
     * @return list<string>
     */
    private function obtenirIdsOrdenats(int $limit, int $offset): array
    {
        $rows = $this->connection->fetchAllAssociative(
            'SELECT id
             FROM db_persones
             ORDER BY nom ASC, cognoms ASC, id ASC
             LIMIT :limit OFFSET :offset',
            [
                'limit' => $limit,
                'offset' => $offset,
            ],
            [
                'limit' => \Doctrine\DBAL\ParameterType::INTEGER,
                'offset' => \Doctrine\DBAL\ParameterType::INTEGER,
            ],
        );

        return array_map(
            static fn (array $row): string => Uuid::fromBytes($row['id'])->toString(),
            $rows,
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function respostaJson(): array
    {
        $content = $this->client->getResponse()->getContent();

        self::assertNotFalse($content);

        $data = json_decode(
            $content,
            true,
            512,
            JSON_THROW_ON_ERROR,
        );

        self::assertIsArray($data);

        return $data;
    }
}
