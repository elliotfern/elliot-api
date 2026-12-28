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

final class ObtenirPersonaControllerTest extends WebTestCase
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

    public function testObtenirPersonaSenseJwtRetornaLaPersona(): void
    {
        $imatgeId = $this->crearImatge();
        $personaId = $this->crearPersona($imatgeId);

        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/persona/'.$personaId,
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
        );

        self::assertTrue($data['success']);

        $persona = $data['data'];

        self::assertIsArray($persona);
        self::assertSame($personaId, $persona['id']);
        self::assertSame('Persona de consulta', $persona['nom']);
        self::assertSame('Test individual', $persona['cognoms']);
        self::assertSame('persona-consulta-test', $persona['slug']);
        self::assertSame('dona', $persona['sexe']);
        self::assertSame($imatgeId, $persona['imatge_id']);

        self::assertSame(12, $persona['dia_naixement']);
        self::assertSame(5, $persona['mes_naixement']);
        self::assertSame(1975, $persona['any_naixement']);

        self::assertNull($persona['dia_defuncio']);
        self::assertNull($persona['mes_defuncio']);
        self::assertNull($persona['any_defuncio']);

        self::assertNull($persona['pais_autor_id']);
        self::assertNull($persona['ciutat_naixement_id']);
        self::assertNull($persona['ciutat_defuncio_id']);

        self::assertSame('https://example.com', $persona['web']);
        self::assertSame(
            'Descripció de la persona de prova.',
            $persona['descripcio'],
        );

        self::assertArrayHasKey('created_at', $persona);
        self::assertArrayHasKey('updated_at', $persona);
    }

    public function testObtenirPersonaInexistentRetorna404(): void
    {
        $personaId = Uuid::uuid7()->toString();

        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/persona/'.$personaId,
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_NOT_FOUND,
            $response->getStatusCode(),
        );

        self::assertFalse($data['success']);
        self::assertNull($data['data']);
    }

    public function testObtenirPersonaAmbUuidInvalidRetorna400(): void
    {
        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/persona/uuid-invalid',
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

    private function crearPersona(string $imatgeId): string
    {
        $personaId = PersonaUuid::fromString(
            Uuid::uuid7()->toString(),
        );

        $persona = new Persona(
            id: $personaId,
            nom: 'Persona de consulta',
            cognoms: 'Test individual',
            slug: 'persona-consulta-test',
            sexe: Sexe::DONA,
            dataNaixement: new DataBiografica(12, 5, 1975),
            dataDefuncio: new DataBiografica(null, null, null),
            paisAutorId: null,
            imatgeId: ImatgeId::fromString($imatgeId),
            ciutatNaixementId: null,
            ciutatDefuncioId: null,
            web: 'https://example.com',
            descripcio: 'Descripció de la persona de prova.',
            createdAt: new \DateTimeImmutable('2026-01-01 10:00:00'),
            updatedAt: new \DateTimeImmutable('2026-01-02 10:00:00'),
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
