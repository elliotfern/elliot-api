<?php

declare(strict_types=1);

namespace Tests\Integration\Presentation\Http\Controller\Imatge;

use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\Repository\ImatgeRepository;
use App\Domain\Imatge\ValueObject\ImatgeId;
use Doctrine\DBAL\Connection;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

final class LlistarImatgesControllerTest extends WebTestCase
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

    public function testLlistarImatgesSenseAutenticacio(): void
    {
        $this->crearImatge(
            'Imatge test',
            '2099-01-01',
            'imatge-test',
        );

        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/imatges',
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
        );

        self::assertTrue($data['success']);
        self::assertIsArray($data['data']['imatges']);
        self::assertNotEmpty($data['data']['imatges']);

        self::assertArrayHasKey(
            'fitxer',
            $data['data']['imatges'][0],
        );

        self::assertArrayHasKey(
            'pagination',
            $data['meta'],
        );

        self::assertSame(1, $data['meta']['pagination']['page']);
        self::assertSame(20, $data['meta']['pagination']['limit']);
        self::assertGreaterThanOrEqual(
            1,
            $data['meta']['pagination']['total'],
        );
    }

    public function testLlistarImatgesAmbPaginacio(): void
    {
        $imatge1 = $this->crearImatge(
            'Imatge paginacio 1',
            '2099-01-01',
            'imatge-paginacio-1',
        );

        $imatge2 = $this->crearImatge(
            'Imatge paginacio 2',
            '2099-01-02',
            'imatge-paginacio-2',
        );

        $imatge3 = $this->crearImatge(
            'Imatge paginacio 3',
            '2099-01-03',
            'imatge-paginacio-3',
        );

        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/imatges?page=1&limit=2',
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
        );

        self::assertTrue($data['success']);

        $imatges = $data['data']['imatges'];
        $pagination = $data['meta']['pagination'];

        self::assertCount(2, $imatges);
        self::assertSame(1, $pagination['page']);
        self::assertSame(2, $pagination['limit']);
        self::assertGreaterThanOrEqual(3, $pagination['total']);

        self::assertSame(
            $imatge3,
            $imatges[0]['id'],
        );

        self::assertSame(
            'imatge-paginacio-3',
            $imatges[0]['fitxer'],
        );

        self::assertSame(
            $imatge2,
            $imatges[1]['id'],
        );

        self::assertSame(
            'imatge-paginacio-2',
            $imatges[1]['fitxer'],
        );

        $this->client->request(
            'GET',
            '/api/imatges?page=2&limit=2',
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
        );

        self::assertTrue($data['success']);

        $imatges = $data['data']['imatges'];
        $pagination = $data['meta']['pagination'];

        self::assertSame(2, $pagination['page']);
        self::assertSame(2, $pagination['limit']);

        self::assertContains(
            $imatge1,
            array_column($imatges, 'id'),
        );

        self::assertContains(
            'imatge-paginacio-1',
            array_column($imatges, 'fitxer'),
        );
    }

    public function testLlistarImatgesAmbPaginaInexistentRetornaLlistaBuida(): void
    {
        $this->crearImatge(
            'Imatge pagina inexistent',
            '2099-01-01',
            'imatge-pagina-inexistent',
        );

        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/imatges?page=999&limit=10',
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
        );

        self::assertTrue($data['success']);
        self::assertSame([], $data['data']['imatges']);

        self::assertSame(
            999,
            $data['meta']['pagination']['page'],
        );

        self::assertSame(
            10,
            $data['meta']['pagination']['limit'],
        );

        self::assertGreaterThanOrEqual(
            1,
            $data['meta']['pagination']['total'],
        );
    }

    public function testLlistarImatgesAmbLimitInvalidRetorna400(): void
    {
        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/imatges?limit=101',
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

    public function testLlistarImatgesAmbPaginaInvalidaRetorna400(): void
    {
        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/imatges?page=0',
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

    private function crearImatge(
        string $nom,
        string $dateCreated,
        string $fitxer,
    ): string {
        $imatgeId = ImatgeId::fromString(
            Uuid::uuid7()->toString(),
        );

        $imatge = new Imatge(
            id: $imatgeId,
            fitxer: $fitxer,
            imatge: $nom,
            extension: 'jpg',
            tipus: ImatgeTipus::Persona,
            dataImatge: null,
            any: null,
            dateCreated: new \DateTimeImmutable($dateCreated),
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
