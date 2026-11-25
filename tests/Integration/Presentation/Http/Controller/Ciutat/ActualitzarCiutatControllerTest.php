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

final class ActualitzarCiutatControllerTest extends WebTestCase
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

    public function testActualitzarCiutatSenseJwtRetorna401(): void
    {
        $paisId = $this->crearPais();
        $ciutatId = $this->crearCiutat($paisId);

        $this->client->getCookieJar()->clear();

        $this->client->jsonRequest(
            'PUT',
            '/api/ciutat/' . $ciutatId,
            [
                'ciutat' => 'Terrassa actualitzada',
                'descripcio' => 'Descripció actualitzada',
                'pais_id' => $paisId,
            ]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    public function testActualitzarCiutatAmbUsuariNormalRetorna403(): void
    {
        $paisId = $this->crearPais();
        $ciutatId = $this->crearCiutat($paisId);

        $this->autenticar('user');

        $this->client->jsonRequest(
            'PUT',
            '/api/ciutat/' . $ciutatId,
            [
                'ciutat' => 'Terrassa actualitzada',
                'descripcio' => 'Descripció actualitzada',
                'pais_id' => $paisId,
            ]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    public function testActualitzarCiutatAmbAdministrador(): void
    {
        $paisIdOriginal = $this->crearPais();
        $paisIdNou = $this->crearPais();

        $ciutatId = $this->crearCiutat($paisIdOriginal);

        $this->autenticar('admin');

        $nom = 'Ciutat actualitzada ' . bin2hex(random_bytes(4));
        $descripcio = 'Nova descripció de la ciutat';

        $this->client->jsonRequest(
            'PUT',
            '/api/ciutat/' . $ciutatId,
            [
                'ciutat' => $nom,
                'descripcio' => $descripcio,
                'pais_id' => $paisIdNou,
            ]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_OK);

        $response = $this->respostaJson();

        self::assertTrue($response['success']);
        self::assertSame(
            'Registre actualitzat correctament.',
            $response['message']
        );

        $ciutat = $response['data'];

        self::assertSame($ciutatId, $ciutat['id']);
        self::assertSame($nom, $ciutat['ciutat']);
        self::assertSame($descripcio, $ciutat['descripcio']);
        self::assertSame($paisIdNou, $ciutat['pais']['id']);

        // Comprobamos que la ciudad se ha actualizado realmente en MariaDB.
        $row = $this->connection->fetchAssociative(
            <<<'SQL'
                SELECT id, ciutat, descripcio, pais_id
                FROM db_geo_ciutats
                WHERE id = :id
                SQL,
            [
                'id' => Uuid::fromString($ciutatId)->getBytes(),
            ]
        );

        self::assertNotFalse($row);

        self::assertSame($nom, $row['ciutat']);
        self::assertSame($descripcio, $row['descripcio']);
        self::assertSame(
            Uuid::fromString($paisIdNou)->getBytes(),
            $row['pais_id']
        );
    }

    public function testActualitzarCiutatAmbIdInvalidRetorna400(): void
    {
        $paisId = $this->crearPais();

        $this->autenticar('admin');

        $this->client->jsonRequest(
            'PUT',
            '/api/ciutat/id-invalid',
            [
                'ciutat' => 'Ciutat actualitzada',
                'descripcio' => 'Descripció actualitzada',
                'pais_id' => $paisId,
            ]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    public function testActualitzarCiutatInexistentRetorna404(): void
    {
        $paisId = $this->crearPais();

        $this->autenticar('admin');

        $this->client->jsonRequest(
            'PUT',
            '/api/ciutat/' . Uuid::uuid7()->toString(),
            [
                'ciutat' => 'Ciutat actualitzada',
                'descripcio' => 'Descripció actualitzada',
                'pais_id' => $paisId,
            ]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);

        $response = $this->respostaJson();

        self::assertSame(
            "No s'ha trobat el registre sol·licitat.",
            $response['message']
        );
    }

    public function testActualitzarCiutatAmbNomBuitRetorna400(): void
    {
        $paisId = $this->crearPais();
        $ciutatId = $this->crearCiutat($paisId);

        $this->autenticar('admin');

        $this->client->jsonRequest(
            'PUT',
            '/api/ciutat/' . $ciutatId,
            [
                'ciutat' => '',
                'descripcio' => 'Descripció actualitzada',
                'pais_id' => $paisId,
            ]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    public function testActualitzarCiutatAmbDescripcioBuidaRetorna400(): void
    {
        $paisId = $this->crearPais();
        $ciutatId = $this->crearCiutat($paisId);

        $this->autenticar('admin');

        $this->client->jsonRequest(
            'PUT',
            '/api/ciutat/' . $ciutatId,
            [
                'ciutat' => 'Ciutat actualitzada',
                'descripcio' => '',
                'pais_id' => $paisId,
            ]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    public function testActualitzarCiutatAmbPaisIdInvalidRetorna400(): void
    {
        $paisId = $this->crearPais();
        $ciutatId = $this->crearCiutat($paisId);

        $this->autenticar('admin');

        $this->client->jsonRequest(
            'PUT',
            '/api/ciutat/' . $ciutatId,
            [
                'ciutat' => 'Ciutat actualitzada',
                'descripcio' => 'Descripció actualitzada',
                'pais_id' => 'id-invalid',
            ]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    public function testActualitzarCiutatAmbPaisInexistentRetorna404(): void
    {
        $paisId = $this->crearPais();
        $ciutatId = $this->crearCiutat($paisId);

        $this->autenticar('admin');

        $this->client->jsonRequest(
            'PUT',
            '/api/ciutat/' . $ciutatId,
            [
                'ciutat' => 'Ciutat actualitzada',
                'descripcio' => 'Descripció actualitzada',
                'pais_id' => Uuid::uuid7()->toString(),
            ]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);

        $response = $this->respostaJson();

        self::assertSame(
            "No s'ha trobat el registre sol·licitat.",
            $response['message']
        );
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

        return $response['data']['id'];
    }

    private function crearCiutat(string $paisId): string
    {
        $id = Uuid::uuid7();

        $nom = 'Ciutat test ' . bin2hex(random_bytes(4));

        $now = (new \DateTimeImmutable())->format('Y-m-d H:i:s');

        $this->connection->insert('db_geo_ciutats', [
            'id' => $id->getBytes(),
            'ciutat' => $nom,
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
