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

final class EliminarPersonaControllerTest extends WebTestCase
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

    public function testEliminarPersonaSenseJwtRetorna401(): void
    {
        $personaId = $this->crearPersona();

        $this->client->getCookieJar()->clear();

        $this->enviarPeticioEliminarPersona($personaId);

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    public function testEliminarPersonaAmbUsuariNormalRetorna403(): void
    {
        $personaId = $this->crearPersona();

        $this->autenticar('user');

        $this->enviarPeticioEliminarPersona($personaId);

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    public function testEliminarPersonaAmbAdministrador(): void
    {
        $imatgeId = $this->crearImatge();
        $personaId = $this->crearPersona($imatgeId);

        $this->autenticar('admin');

        $this->enviarPeticioEliminarPersona($personaId);

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
        );

        self::assertTrue($data['success']);
        self::assertNull($data['data']);

        $personaRow = $this->connection->fetchAssociative(
            'SELECT id FROM db_persones WHERE id = :id',
            [
                'id' => Uuid::fromString($personaId)->getBytes(),
            ],
        );

        self::assertFalse($personaRow);

        $imatgeCount = $this->connection->fetchOne(
            'SELECT COUNT(*) FROM db_img WHERE id = :id',
            [
                'id' => Uuid::fromString($imatgeId)->getBytes(),
            ],
        );

        self::assertSame(1, (int) $imatgeCount);
    }

    public function testEliminarPersonaInexistentRetorna404(): void
    {
        $this->autenticar('admin');

        $personaId = Uuid::uuid7()->toString();

        $this->enviarPeticioEliminarPersona($personaId);

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_NOT_FOUND,
            $response->getStatusCode(),
        );

        self::assertFalse($data['success']);
        self::assertNull($data['data']);
    }

    public function testEliminarPersonaNoEliminaLaImatgeAssociada(): void
    {
        $imatgeId = $this->crearImatge();
        $personaId = $this->crearPersona($imatgeId);

        $this->autenticar('admin');

        $this->enviarPeticioEliminarPersona($personaId);

        self::assertResponseStatusCodeSame(Response::HTTP_OK);

        $imatgeRow = $this->connection->fetchAssociative(
            'SELECT id, fitxer FROM db_img WHERE id = :id',
            [
                'id' => Uuid::fromString($imatgeId)->getBytes(),
            ],
        );

        self::assertIsArray($imatgeRow);
        self::assertSame(
            'persona-test-'.$imatgeId,
            $imatgeRow['fitxer'],
        );
    }

    private function enviarPeticioEliminarPersona(string $personaId): void
    {
        $this->client->request(
            'DELETE',
            '/api/persona/'.$personaId,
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
            nom: 'Persona per eliminar',
            cognoms: 'Test',
            slug: 'persona-per-eliminar-'.$personaId->toString(),
            sexe: Sexe::DONA,
            dataNaixement: new DataBiografica(1, 1, 1970),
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
