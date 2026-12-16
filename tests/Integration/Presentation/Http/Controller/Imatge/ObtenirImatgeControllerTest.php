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

final class ObtenirImatgeControllerTest extends WebTestCase
{
    private const string FITXER = 'imatge-test';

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

    public function testObtenirImatgeSenseAutenticacio(): void
    {
        $imatgeId = $this->crearImatge();

        // La consulta GET ha de ser pública.
        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/imatge/'.$imatgeId,
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
        );

        self::assertTrue($data['success']);
        self::assertSame(
            'Obtenció de dades correctament.',
            $data['message'],
        );

        $imatge = $data['data']['imatge'];

        self::assertSame($imatgeId, $imatge['id']);
        self::assertSame('Imatge test', $imatge['imatge']);
        self::assertSame(self::FITXER, $imatge['fitxer']);
        self::assertNotSame($imatgeId, $imatge['fitxer']);
        self::assertSame('jpg', $imatge['extension']);
        self::assertSame('persona', $imatge['tipus']);
        self::assertSame('2026-01-15', $imatge['data_imatge']);
        self::assertNull($imatge['any']);
    }

    public function testObtenirImatgeAmbIdentificadorInvalidRetorna400(): void
    {
        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/imatge/identificador-invalid',
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_BAD_REQUEST,
            $response->getStatusCode(),
        );

        self::assertFalse($data['success']);
        self::assertSame(
            'Hi ha errors de validació en les dades.',
            $data['message'],
        );

        self::assertNull($data['data']);
    }

    public function testObtenirImatgeInexistentRetorna404(): void
    {
        $imatgeId = Uuid::uuid7()->toString();

        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/imatge/'.$imatgeId,
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_NOT_FOUND,
            $response->getStatusCode(),
        );

        self::assertFalse($data['success']);
        self::assertSame(
            "No s'ha trobat el registre sol·licitat.",
            $data['message'],
        );

        self::assertNull($data['data']);
    }

    private function crearImatge(): string
    {
        $imatgeId = ImatgeId::fromString(
            Uuid::uuid7()->toString(),
        );

        $imatge = new Imatge(
            id: $imatgeId,
            fitxer: self::FITXER,
            imatge: 'Imatge test',
            extension: 'jpg',
            tipus: ImatgeTipus::Persona,
            dataImatge: new \DateTimeImmutable('2026-01-15 12:30:00'),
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
