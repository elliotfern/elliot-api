<?php

declare(strict_types=1);

namespace Tests\Integration\Presentation\Http\Controller\Pais;

use App\Infrastructure\Security\FirebaseTokenService;
use Doctrine\DBAL\Connection;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\BrowserKit\Cookie;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Ramsey\Uuid\Uuid;

final class PaisControllerTest extends WebTestCase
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

    public function testListarPaisSenseAutenticacio(): void
    {
        $this->client->request('GET', '/api/pais');

        self::assertResponseIsSuccessful();

        $response = $this->respostaJson();

        self::assertTrue($response['success']);
        self::assertIsArray($response['data']);
    }

    public function testObtenirPaisSenseAutenticacio(): void
    {
        $id = $this->crearPais();

        $this->client->getCookieJar()->clear();

        $this->client->request('GET', '/api/pais/' . $id);

        self::assertResponseIsSuccessful();

        $response = $this->respostaJson();

        self::assertTrue($response['success']);
        self::assertSame($id, $response['data']['pais']['id']);
    }

    public function testCrearPaisSenseJwtRetorna401(): void
    {
        $this->client->request(
            'POST',
            '/api/pais',
            server: ['CONTENT_TYPE' => 'application/json'],
            content: json_encode(['pais' => 'País anónimo'], JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    public function testCrearPaisAmbUsuariNormalRetorna403(): void
    {
        $this->autenticar('user');

        $this->client->jsonRequest(
            'POST',
            '/api/pais',
            ['pais' => 'País usuario']
        );

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    public function testCrearPaisAmbAdministrador(): void
    {
        $this->autenticar('admin');

        $this->client->jsonRequest(
            'POST',
            '/api/pais',
            ['pais' => 'País creado por test']
        );

        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);

        $response = $this->respostaJson();

        self::assertTrue($response['success']);
        self::assertSame(
            'País creado por test',
            $response['data']['pais']['pais']
        );
    }

    public function testCrearPaisAmbNomBuitRetorna400(): void
    {
        $this->autenticar('admin');

        $this->client->jsonRequest(
            'POST',
            '/api/pais',
            ['pais' => '']
        );

        self::assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    public function testActualitzarPaisAmbAdministrador(): void
    {
        $id = $this->crearPais();

        $this->autenticar('admin');

        $this->client->jsonRequest(
            'PUT',
            '/api/pais/' . $id,
            ['pais' => 'País actualizado']
        );

        self::assertResponseIsSuccessful();

        $response = $this->respostaJson();

        self::assertTrue($response['success']);
        self::assertSame(
            'País actualizado',
            $response['data']['pais']['pais']
        );
    }

    public function testEliminarPaisAmbAdministrador(): void
    {
        $id = $this->crearPais();

        $this->autenticar('admin');

        $this->client->request('DELETE', '/api/pais/' . $id);

        self::assertResponseIsSuccessful();

        $response = $this->respostaJson();

        self::assertTrue($response['success']);
    }

    public function testObtenirPaisAmbIdInvalidRetorna400(): void
    {
        $this->client->request('GET', '/api/pais/id-invalid');

        self::assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    public function testObtenirPaisInexistentRetorna404(): void
    {
        $id = Uuid::uuid7()->toString();

        $this->client->request('GET', '/api/pais/' . $id);

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    public function testActualitzarPaisInexistentRetorna404(): void
    {
        $id = Uuid::uuid7()->toString();

        $this->autenticar('admin');

        $this->client->jsonRequest(
            'PUT',
            '/api/pais/' . $id,
            ['pais' => 'País inexistente']
        );

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    public function testEliminarPaisInexistentRetorna404(): void
    {
        $id = Uuid::uuid7()->toString();

        $this->autenticar('admin');

        $this->client->request('DELETE', '/api/pais/' . $id);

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

        self::assertInstanceOf(FirebaseTokenService::class, $tokenService);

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

    public function testTokenCaducatRetorna401(): void
    {
        $tokenService = static::getContainer()->get(FirebaseTokenService::class);

        self::assertInstanceOf(FirebaseTokenService::class, $tokenService);

        $token = $tokenService->encode([
            'user_id' => Uuid::uuid7()->toString(),
            'role' => 'admin',
            'iat' => time() - 7200,
            'exp' => time() - 3600,
        ]);

        $this->assertTokenRetorna401($token);
    }

    public function testTokenManipulatRetorna401(): void
    {
        $this->assertTokenRetorna401('token-manipulado');
    }

    public function testCrearPaisAmbRolDesconegutRetorna403(): void
    {
        $this->autenticar('superadmin');

        $this->client->request(
            'POST',
            '/api/pais',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(
                ['nom' => 'País de prueba'],
                JSON_THROW_ON_ERROR
            )
        );

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    public function testMetodoPatchNoPermesRetorna405(): void
    {
        $this->client->request(
            'PATCH',
            '/api/pais'
        );

        self::assertResponseStatusCodeSame(
            Response::HTTP_METHOD_NOT_ALLOWED
        );
    }

    public function testMetodoPatchEnPaisIndividualRetorna405(): void
    {
        $id = Uuid::uuid7()->toString();

        $this->client->request(
            'PATCH',
            '/api/pais/' . $id
        );

        self::assertResponseStatusCodeSame(
            Response::HTTP_METHOD_NOT_ALLOWED
        );
    }

    private function assertTokenRetorna401(string $token): void
    {
        $this->client->getCookieJar()->set(
            new Cookie('token', $token)
        );

        $this->client->request('GET', '/api/pais');

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }
}
