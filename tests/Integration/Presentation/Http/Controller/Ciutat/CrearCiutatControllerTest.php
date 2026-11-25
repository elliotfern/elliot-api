<?php

declare(strict_types=1);

namespace Tests\Integration\Presentation\Http\Controller\Ciutat;

use App\Infrastructure\Security\FirebaseTokenService;
use Doctrine\DBAL\Connection;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\BrowserKit\Cookie;
use Symfony\Component\BrowserKit\AbstractBrowser;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

final class CrearCiutatControllerTest extends WebTestCase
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
            'Los tests HTTP deben ejecutarse exclusivamente contra la base de datos de pruebas.'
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

    public function testCrearCiutatSenseJwtRetorna401(): void
    {
        $paisId = $this->crearPais();
        $this->client->getCookieJar()->clear();

        $this->client->jsonRequest(
            'POST',
            '/api/ciutat',
            [
                'ciutat' => 'Terrassa',
                'descripcio' => 'Ciutat de prova',
                'pais_id' => $paisId,
            ]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    public function testCrearCiutatAmbUsuariNormalRetorna403(): void
    {
        $paisId = $this->crearPais();

        $this->autenticar('user');

        $this->client->jsonRequest(
            'POST',
            '/api/ciutat',
            [
                'ciutat' => 'Terrassa',
                'descripcio' => 'Ciutat de prova',
                'pais_id' => $paisId,
            ]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    public function testCrearCiutatAmbAdministrador(): void
    {
        $paisId = $this->crearPais();

        $this->autenticar('admin');

        $nom = 'Ciutat test ' . bin2hex(random_bytes(4));
        $descripcio = 'Descripció de la ciutat de prova';

        $this->client->jsonRequest(
            'POST',
            '/api/ciutat',
            [
                'ciutat' => $nom,
                'descripcio' => $descripcio,
                'pais_id' => $paisId,
            ]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);

        $response = $this->respostaJson();

        self::assertTrue($response['success']);
        self::assertSame(
            'Ciudad creada correctamente.',
            $response['message']
        );

        $ciutat = $response['data']['ciutat'];

        self::assertSame($nom, $ciutat['ciutat']);
        self::assertSame($descripcio, $ciutat['descripcio']);
        self::assertSame($paisId, $ciutat['pais']['id']);
        self::assertNotEmpty($ciutat['id']);

        self::assertStringStartsWith(
            'País test ',
            $ciutat['pais']['pais']
        );

        // Comprobamos que la ciudad existe realmente en MariaDB.
        $row = $this->connection->fetchAssociative(
            <<<'SQL'
                SELECT id, ciutat, descripcio, pais_id
                FROM db_geo_ciutats
                WHERE id = :id
                SQL,
            [
                'id' => Uuid::fromString($ciutat['id'])->getBytes(),
            ]
        );

        self::assertNotFalse($row);

        self::assertSame($nom, $row['ciutat']);
        self::assertSame($descripcio, $row['descripcio']);
        self::assertSame(
            Uuid::fromString($paisId)->getBytes(),
            $row['pais_id']
        );
    }

    public function testCrearCiutatAmbNomBuitRetorna400(): void
    {
        $paisId = $this->crearPais();

        $this->autenticar('admin');

        $this->client->jsonRequest(
            'POST',
            '/api/ciutat',
            [
                'ciutat' => '',
                'descripcio' => 'Descripció de prova',
                'pais_id' => $paisId,
            ]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    public function testCrearCiutatAmbDescripcioBuidaRetorna400(): void
    {
        $paisId = $this->crearPais();

        $this->autenticar('admin');

        $this->client->jsonRequest(
            'POST',
            '/api/ciutat',
            [
                'ciutat' => 'Ciutat de prova',
                'descripcio' => '',
                'pais_id' => $paisId,
            ]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    public function testCrearCiutatAmbPaisIdInvalidRetorna400(): void
    {
        $this->autenticar('admin');

        $this->client->jsonRequest(
            'POST',
            '/api/ciutat',
            [
                'ciutat' => 'Ciutat de prova',
                'descripcio' => 'Descripció de prova',
                'pais_id' => 'id-invalid',
            ]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    public function testCrearCiutatAmbPaisInexistentRetorna404(): void
    {
        $this->autenticar('admin');

        $this->client->jsonRequest(
            'POST',
            '/api/ciutat',
            [
                'ciutat' => 'Ciutat de prova',
                'descripcio' => 'Descripció de prova',
                'pais_id' => Uuid::uuid7()->toString(),
            ]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    private function crearPais(): string
    {
        $this->autenticar('admin');

        $nom = 'País test ' . bin2hex(random_bytes(4));

        $this->client->jsonRequest(
            'POST',
            '/api/pais',
            ['pais' => $nom]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);

        $response = $this->respostaJson();

        return $response['data']['pais']['id'];
    }

    private function autenticar(string $role): void
    {
        $tokenService = static::getContainer()->get(
            FirebaseTokenService::class
        );

        self::assertInstanceOf(
            FirebaseTokenService::class,
            $tokenService
        );

        $token = $tokenService->encode([
            'user_id' => Uuid::uuid7()->toString(),
            'role' => $role,
            'iat' => time(),
            'exp' => time() + 3600,
        ]);

        $this->client->getCookieJar()->set(
            new Cookie('token', $token)
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function respostaJson(): array
    {
        $content = $this->client->getResponse()->getContent();

        self::assertNotFalse($content);

        $response = json_decode(
            $content,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        self::assertIsArray($response);

        return $response;
    }
}
