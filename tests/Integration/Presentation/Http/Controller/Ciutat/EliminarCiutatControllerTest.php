<?php

declare(strict_types=1);

namespace Tests\Integration\Presentation\Http\Controller\Ciutat;

use App\Infrastructure\Security\FirebaseTokenService;
use Doctrine\DBAL\Connection;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\BrowserKit\Cookie;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

final class EliminarCiutatControllerTest extends WebTestCase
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

    public function testEliminarCiutatSenseAutenticacioRetorna401(): void
    {
        $paisId = $this->crearPais();
        $ciutatId = $this->crearCiutat($paisId);

        $this->client->getCookieJar()->clear();

        $this->client->request(
            'DELETE',
            '/api/ciutat/' . $ciutatId
        );

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    public function testEliminarCiutatAmbUsuariNormalRetorna403(): void
    {
        $paisId = $this->crearPais();
        $ciutatId = $this->crearCiutat($paisId);

        $this->autenticar('user');

        $this->client->request(
            'DELETE',
            '/api/ciutat/' . $ciutatId
        );

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);

        self::assertSame(
            1,
            (int) $this->connection->fetchOne(
                'SELECT COUNT(*) FROM db_geo_ciutats WHERE id = ?',
                [Uuid::fromString($ciutatId)->getBytes()]
            )
        );
    }

    public function testEliminarCiutatComAdministrador(): void
    {
        $paisId = $this->crearPais();
        $ciutatId = $this->crearCiutat($paisId);

        $this->autenticar('admin');

        $this->client->request(
            'DELETE',
            '/api/ciutat/' . $ciutatId
        );

        self::assertResponseStatusCodeSame(Response::HTTP_OK);

        $response = $this->respostaJson();

        self::assertTrue($response['success']);
        self::assertSame(
            'Registre eliminat amb èxit.',
            $response['message']
        );
        self::assertSame([], $response['errors']);
        self::assertNull($response['data']);

        self::assertSame(
            0,
            (int) $this->connection->fetchOne(
                'SELECT COUNT(*) FROM db_geo_ciutats WHERE id = ?',
                [Uuid::fromString($ciutatId)->getBytes()]
            )
        );
    }

    public function testEliminarCiutatAmbIdentificadorInvalidRetorna400(): void
    {
        $this->autenticar('admin');

        $this->client->request(
            'DELETE',
            '/api/ciutat/identificador-invalid'
        );

        self::assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);

        $response = $this->respostaJson();

        self::assertFalse($response['success']);
        self::assertSame(
            'Hi ha errors de validació en les dades.',
            $response['message']
        );
        self::assertNotEmpty($response['errors']);
        self::assertNull($response['data']);
    }

    public function testEliminarCiutatInexistentRetorna404(): void
    {
        $this->autenticar('admin');

        $ciutatId = Uuid::uuid7()->toString();

        $this->client->request(
            'DELETE',
            '/api/ciutat/' . $ciutatId
        );

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);

        $response = $this->respostaJson();

        self::assertFalse($response['success']);
        self::assertSame(
            "No s'ha trobat el registre sol·licitat.",
            $response['message']
        );
        self::assertSame([], $response['errors']);
        self::assertNull($response['data']);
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

        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);

        $response = $this->respostaJson();

        return $response['data']['id'];
    }

    private function crearCiutat(string $paisId): string
    {
        $id = Uuid::uuid7();
        $now = (new \DateTimeImmutable())->format('Y-m-d H:i:s');

        $this->connection->insert('db_geo_ciutats', [
            'id' => $id->getBytes(),
            'ciutat' => 'Ciutat test ' . bin2hex(random_bytes(4)),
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

        self::assertIsString($content);

        /** @var array<string, mixed> $response */
        $response = json_decode(
            $content,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        return $response;
    }
}
