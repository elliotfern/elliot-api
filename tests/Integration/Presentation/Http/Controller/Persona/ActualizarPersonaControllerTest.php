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
use App\Infrastructure\Security\FirebaseTokenService;
use Doctrine\DBAL\Connection;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\BrowserKit\Cookie;
use Symfony\Component\HttpFoundation\Response;

final class ActualizarPersonaControllerTest extends WebTestCase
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

    public function testActualizarPersonaSenseJwtRetorna401(): void
    {
        $personaId = $this->crearPersona();

        $this->client->getCookieJar()->clear();

        $this->enviarPeticioActualitzarPersona($personaId);

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    public function testActualizarPersonaAmbUsuariNormalRetorna403(): void
    {
        $personaId = $this->crearPersona();

        $this->autenticar('user');

        $this->enviarPeticioActualitzarPersona($personaId);

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    public function testActualizarPersonaAmbAdministrador(): void
    {
        $imatgeId = $this->crearImatge();
        $personaId = $this->crearPersona($imatgeId);

        $this->autenticar('admin');

        $this->enviarPeticioActualitzarPersona(
            $personaId,
            [
                'sexe' => 'home',
                'imatge_id' => $imatgeId,
                'nom' => 'Persona actualitzada',
                'cognoms' => 'Cognoms nous',
                'slug' => 'persona-actualitzada',
                'dia_naixement' => 20,
                'mes_naixement' => 8,
                'any_naixement' => 1985,
                'web' => 'https://example.org',
                'descripcio' => 'Descripció actualitzada.',
            ],
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
        );

        self::assertTrue($data['success']);

        $persona = $data['data']['persona'];

        self::assertIsArray($persona);
        self::assertSame($personaId, $persona['id']);
        self::assertSame('Persona actualitzada', $persona['nom']);
        self::assertSame('Cognoms nous', $persona['cognoms']);
        self::assertSame('persona-actualitzada', $persona['slug']);
        self::assertSame('home', $persona['sexe']);
        self::assertSame($imatgeId, $persona['imatge_id']);

        self::assertSame(20, $persona['dia_naixement']);
        self::assertSame(8, $persona['mes_naixement']);
        self::assertSame(1985, $persona['any_naixement']);

        self::assertNull($persona['dia_defuncio']);
        self::assertNull($persona['mes_defuncio']);
        self::assertNull($persona['any_defuncio']);

        self::assertSame('https://example.org', $persona['web']);
        self::assertSame(
            'Descripció actualitzada.',
            $persona['descripcio'],
        );

        $row = $this->connection->fetchAssociative(
            'SELECT * FROM db_persones WHERE id = :id',
            [
                'id' => Uuid::fromString($personaId)->getBytes(),
            ],
        );

        self::assertIsArray($row);
        self::assertSame('Persona actualitzada', $row['nom']);
        self::assertSame('Cognoms nous', $row['cognoms']);
        self::assertSame('persona-actualitzada', $row['slug']);
        self::assertSame('home', $row['sexe']);
        self::assertSame(
            Uuid::fromString($imatgeId)->getBytes(),
            $row['img_id'],
        );
    }

    public function testActualizarPersonaReemplaçaElsCampsOpcionalsOmesos(): void
    {
        $imatgeId = $this->crearImatge();
        $personaId = $this->crearPersona($imatgeId);

        $this->autenticar('admin');

        $this->enviarPeticioActualitzarPersona(
            $personaId,
            [
                'sexe' => 'dona',
                'imatge_id' => $imatgeId,
            ],
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
        );

        self::assertTrue($data['success']);

        $persona = $data['data']['persona'];

        self::assertSame($personaId, $persona['id']);
        self::assertSame('dona', $persona['sexe']);

        self::assertNull($persona['nom']);
        self::assertNull($persona['cognoms']);
        self::assertNull($persona['slug']);
        self::assertNull($persona['dia_naixement']);
        self::assertNull($persona['mes_naixement']);
        self::assertNull($persona['any_naixement']);
        self::assertNull($persona['dia_defuncio']);
        self::assertNull($persona['mes_defuncio']);
        self::assertNull($persona['any_defuncio']);
        self::assertNull($persona['pais_autor_id']);
        self::assertNull($persona['ciutat_naixement_id']);
        self::assertNull($persona['ciutat_defuncio_id']);
        self::assertNull($persona['web']);
        self::assertNull($persona['descripcio']);
    }

    public function testActualizarPersonaInexistentRetorna404(): void
    {
        $this->autenticar('admin');

        $personaId = Uuid::uuid7()->toString();
        $imatgeId = $this->crearImatge();

        $this->enviarPeticioActualitzarPersona(
            $personaId,
            [
                'sexe' => 'home',
                'imatge_id' => $imatgeId,
            ],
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

    public function testActualizarPersonaAmbSexeInvalidRetorna422(): void
    {
        $imatgeId = $this->crearImatge();
        $personaId = $this->crearPersona($imatgeId);

        $this->autenticar('admin');

        $this->enviarPeticioActualitzarPersona(
            $personaId,
            [
                'sexe' => 'invalid',
                'imatge_id' => $imatgeId,
            ],
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_UNPROCESSABLE_ENTITY,
            $response->getStatusCode(),
        );

        self::assertFalse($data['success']);
        self::assertNull($data['data']);
    }

    public function testActualizarPersonaAmbImatgeInexistentRetorna404(): void
    {
        $imatgeId = $this->crearImatge();
        $personaId = $this->crearPersona($imatgeId);

        $this->autenticar('admin');

        $this->enviarPeticioActualitzarPersona(
            $personaId,
            [
                'sexe' => 'home',
                'imatge_id' => Uuid::uuid7()->toString(),
            ],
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

    public function testActualizarPersonaAmbDataBiograficaInvalidaRetorna422(): void
    {
        $imatgeId = $this->crearImatge();
        $personaId = $this->crearPersona($imatgeId);

        $this->autenticar('admin');

        $this->enviarPeticioActualitzarPersona(
            $personaId,
            [
                'sexe' => 'home',
                'imatge_id' => $imatgeId,
                'dia_naixement' => 31,
                'mes_naixement' => 2,
                'any_naixement' => 1985,
            ],
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_UNPROCESSABLE_ENTITY,
            $response->getStatusCode(),
        );

        self::assertFalse($data['success']);
        self::assertNull($data['data']);
    }

    /**
     * @param array<string, mixed>|null $payload
     */
    private function enviarPeticioActualitzarPersona(
        string $personaId,
        ?array $payload = null,
    ): void {
        $this->client->request(
            'PUT',
            '/api/persona/'.$personaId,
            server: [
                'CONTENT_TYPE' => 'application/json',
            ],
            content: json_encode(
                $payload ?? [
                    'sexe' => 'home',
                    'imatge_id' => Uuid::uuid7()->toString(),
                ],
                JSON_THROW_ON_ERROR,
            ),
        );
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

    private function crearPersona(?string $imatgeId = null): string
    {
        $imatgeId ??= $this->crearImatge();

        $personaId = PersonaUuid::fromString(
            Uuid::uuid7()->toString(),
        );

        $persona = new Persona(
            id: $personaId,
            nom: 'Nom anterior',
            cognoms: 'Cognoms anteriors',
            slug: 'persona-anterior',
            sexe: Sexe::DONA,
            dataNaixement: new DataBiografica(1, 1, 1970),
            dataDefuncio: new DataBiografica(null, null, null),
            paisAutorId: null,
            imatgeId: ImatgeId::fromString($imatgeId),
            ciutatNaixementId: null,
            ciutatDefuncioId: null,
            web: 'https://old.example.com',
            descripcio: 'Descripció anterior.',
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

    private function autenticar(string $role): void
    {
        $tokenService = static::getContainer()->get(
            FirebaseTokenService::class,
        );

        self::assertInstanceOf(
            FirebaseTokenService::class,
            $tokenService,
        );

        $token = $tokenService->encode([
            'user_id' => Uuid::uuid7()->toString(),
            'role' => $role,
            'iat' => time(),
            'exp' => time() + 3600,
        ]);

        $this->client->getCookieJar()->set(
            new Cookie('token', $token),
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
