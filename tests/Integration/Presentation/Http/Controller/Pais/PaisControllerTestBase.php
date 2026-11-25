<?php

declare(strict_types=1);

namespace Tests\Integration\Presentation\Http\Controller\Pais;

use App\Infrastructure\Security\FirebaseTokenService;
use Doctrine\DBAL\Connection;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\BrowserKit\Cookie;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

abstract class PaisControllerTestBase extends WebTestCase
{
    protected KernelBrowser $client;

    protected Connection $connection;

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
        if ($this->connection->isTransactionActive()) {
            $this->connection->rollBack();
        }

        parent::tearDown();
    }

    protected function crearPais(): string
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

        return $response['data']['id'];
    }

    protected function autenticar(string $role): void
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
    protected function respostaJson(): array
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

    protected function assertTokenRetorna401(string $token): void
    {
        $this->client->getCookieJar()->set(
            new Cookie('token', $token)
        );

        $this->client->request('GET', '/api/pais');

        self::assertResponseStatusCodeSame(
            Response::HTTP_UNAUTHORIZED
        );
    }
}
