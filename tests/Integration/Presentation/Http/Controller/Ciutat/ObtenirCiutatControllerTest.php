<?php

declare(strict_types=1);

namespace App\Tests\Integration\Presentation\Http\Controller\Ciutat;

use App\Infrastructure\Security\FirebaseTokenService;
use Doctrine\DBAL\Connection;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\BrowserKit\Cookie;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

final class ObtenirCiutatControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private Connection $connection;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = static::createClient();
        $this->client->disableReboot();

        $this->connection = static::getContainer()->get(Connection::class);

        self::assertSame(
            'epgylzqu_elliot_cat_test',
            $this->connection->getDatabase()
        );

        $this->connection->beginTransaction();
    }

    protected function tearDown(): void
    {
        if ($this->connection->isTransactionActive()) {
            $this->connection->rollBack();
        }

        parent::tearDown();
    }

    public function testObtenirCiutatSenseAutenticacio(): void
    {
        $paisId = $this->crearPais();
        $ciutatId = $this->crearCiutat($paisId);

        // La consulta GET ha de ser pública.
        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/ciutat/' . $ciutatId
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(Response::HTTP_OK, $response->getStatusCode());
        self::assertTrue($data['success']);
        self::assertSame('Ciutat obtinguda correctament.', $data['message']);

        self::assertSame($ciutatId, $data['data']['id']);
        self::assertSame('Ciutat test', $data['data']['ciutat']);
        self::assertSame(
            'Descripció original de prova',
            $data['data']['descripcio']
        );

        self::assertSame($paisId, $data['data']['pais']['id']);
        self::assertNotEmpty($data['data']['pais']['pais']);

        self::assertArrayHasKey('created_at', $data['data']);
        self::assertArrayHasKey('updated_at', $data['data']);
    }

    public function testObtenirCiutatAmbIdentificadorInvalid(): void
    {
        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/ciutat/identificador-invalid'
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_BAD_REQUEST,
            $response->getStatusCode()
        );

        self::assertFalse($data['success']);
        self::assertSame(
            'Identificador de ciutat no vàlid.',
            $data['message']
        );

        self::assertNull($data['data']);
    }

    public function testObtenirCiutatInexistent(): void
    {
        $ciutatId = Uuid::uuid7()->toString();

        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/ciutat/' . $ciutatId
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_NOT_FOUND,
            $response->getStatusCode()
        );

        self::assertFalse($data['success']);
        self::assertSame(
            'La ciudad indicada no existe.',
            $data['message']
        );

        self::assertNull($data['data']);
    }

    private function crearPais(): string
    {
        $this->autenticar('admin');

        $this->client->request(
            'POST',
            '/api/pais',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'pais' => 'País test ' . bin2hex(random_bytes(4)),
            ], JSON_THROW_ON_ERROR)
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_CREATED,
            $response->getStatusCode()
        );

        return $data['data']['pais']['id'];
    }

    private function crearCiutat(string $paisId): string
    {
        $id = Uuid::uuid7();
        $now = (new \DateTimeImmutable())->format('Y-m-d H:i:s');

        $this->connection->insert('db_geo_ciutats', [
            'id' => $id->getBytes(),
            'ciutat' => 'Ciutat test',
            'descripcio' => 'Descripció original de prova',
            'pais_id' => Uuid::fromString($paisId)->getBytes(),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return $id->toString();
    }

    private function autenticar(string $role): void
    {
        $tokenService = static::getContainer()->get(
            FirebaseTokenService::class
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

        $data = json_decode(
            $content,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        self::assertIsArray($data);

        return $data;
    }
}
