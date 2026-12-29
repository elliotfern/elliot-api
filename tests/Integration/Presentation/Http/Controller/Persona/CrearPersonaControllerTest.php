<?php

declare(strict_types=1);

namespace Tests\Integration\Presentation\Http\Controller\Persona;

use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\Repository\ImatgeRepository;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Infrastructure\Security\FirebaseTokenService;
use Doctrine\DBAL\Connection;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\BrowserKit\Cookie;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Response;

final class CrearPersonaControllerTest extends WebTestCase
{
    private const string STORAGE_PATH = '/tmp/elliot-api-imatges-test';

    private KernelBrowser $client;

    private Connection $connection;

    /** @var list<string> */
    private array $fitxersDesats = [];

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
        foreach ($this->fitxersDesats as $fitxer) {
            if (is_file($fitxer)) {
                unlink($fitxer);
            }
        }

        $directoriPersona = self::STORAGE_PATH
            .DIRECTORY_SEPARATOR
            .'persona';

        if (
            is_dir($directoriPersona)
            && [] === array_diff(
                scandir($directoriPersona) ?: [],
                ['.', '..'],
            )
        ) {
            rmdir($directoriPersona);
        }

        if (
            isset($this->connection)
            && $this->connection->isTransactionActive()
        ) {
            $this->connection->rollBack();
        }

        parent::tearDown();
    }

    public function testCrearPersonaSenseJwtRetorna401(): void
    {
        $this->client->getCookieJar()->clear();

        $this->enviarPeticioCrearPersona();

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    public function testCrearPersonaAmbUsuariNormalRetorna403(): void
    {
        $this->autenticar('user');

        $this->enviarPeticioCrearPersona();

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    public function testCrearPersonaAmbAdministrador(): void
    {
        $imatgeId = $this->crearImatge();

        $this->autenticar('admin');

        $this->enviarPeticioCrearPersona(
            [
                'sexe' => 'home',
                'imatge_id' => $imatgeId,
                'nom' => 'Persona d’integració',
                'cognoms' => 'Prova',
                'slug' => 'persona-integracio-prova',
                'dia_naixement' => 15,
                'mes_naixement' => 6,
                'any_naixement' => 1980,
                'web' => 'https://example.com',
                'descripcio' => 'Descripció de prova d’integració.',
            ],
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_CREATED,
            $response->getStatusCode(),
        );

        self::assertTrue($data['success']);

        $persona = $data['data']['persona'];

        self::assertIsArray($persona);
        self::assertIsString($persona['id']);

        self::assertSame('Persona d’integració', $persona['nom']);
        self::assertSame('Prova', $persona['cognoms']);
        self::assertSame('persona-integracio-prova', $persona['slug']);
        self::assertSame('home', $persona['sexe']);
        self::assertSame($imatgeId, $persona['imatge_id']);

        self::assertSame(15, $persona['dia_naixement']);
        self::assertSame(6, $persona['mes_naixement']);
        self::assertSame(1980, $persona['any_naixement']);

        self::assertNull($persona['dia_defuncio']);
        self::assertNull($persona['mes_defuncio']);
        self::assertNull($persona['any_defuncio']);

        self::assertSame('https://example.com', $persona['web']);
        self::assertSame(
            'Descripció de prova d’integració.',
            $persona['descripcio'],
        );

        $row = $this->connection->fetchAssociative(
            'SELECT * FROM db_persones WHERE id = :id',
            [
                'id' => Uuid::fromString($persona['id'])->getBytes(),
            ],
        );

        self::assertIsArray($row);
        self::assertSame('Persona d’integració', $row['nom']);
        self::assertSame('Prova', $row['cognoms']);
        self::assertSame('persona-integracio-prova', $row['slug']);
        self::assertSame('home', $row['sexe']);
        self::assertSame(
            Uuid::fromString($imatgeId)->getBytes(),
            $row['img_id'],
        );
    }

    public function testCrearPersonaAmbImatgePujada(): void
    {
        $this->autenticar('admin');

        $imatgeNom = 'Imatge pujada per Persona';

        $this->enviarPeticioCrearPersonaAmbImatge(
            [
                'sexe' => 'home',
                'imatge' => $imatgeNom,
                'nom' => 'Persona amb imatge nova',
                'cognoms' => 'Prova',
                'slug' => 'persona-amb-imatge-nova',
            ],
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_CREATED,
            $response->getStatusCode(),
        );

        self::assertTrue($data['success']);

        $persona = $data['data']['persona'];

        self::assertIsArray($persona);
        self::assertIsString($persona['id']);
        self::assertIsString($persona['imatge_id']);

        $imatgeId = $persona['imatge_id'];

        $imatge = $this->connection->fetchAssociative(
            'SELECT * FROM db_img WHERE id = :id',
            [
                'id' => Uuid::fromString($imatgeId)->getBytes(),
            ],
        );

        self::assertIsArray($imatge);
        self::assertSame($imatgeNom, $imatge['imatge']);
        self::assertSame('persona', $imatge['tipus']);
        self::assertSame('jpg', $imatge['extension']);
        self::assertSame('imatge-pujada-per-persona', $imatge['fitxer']);

        $fitxerFisic = self::STORAGE_PATH
            .DIRECTORY_SEPARATOR
            .'persona'
            .DIRECTORY_SEPARATOR
            .$imatge['fitxer']
            .'.'
            .$imatge['extension'];

        $this->fitxersDesats[] = $fitxerFisic;

        self::assertFileExists($fitxerFisic);

        $personaRow = $this->connection->fetchAssociative(
            'SELECT img_id FROM db_persones WHERE id = :id',
            [
                'id' => Uuid::fromString($persona['id'])->getBytes(),
            ],
        );

        self::assertIsArray($personaRow);
        self::assertSame(
            Uuid::fromString($imatgeId)->getBytes(),
            $personaRow['img_id'],
        );
    }

    public function testCrearPersonaAmbSexeInvalidRetorna422(): void
    {
        $imatgeId = $this->crearImatge();

        $this->autenticar('admin');

        $this->enviarPeticioCrearPersona([
            'sexe' => 'invalid',
            'imatge_id' => $imatgeId,
        ]);

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_UNPROCESSABLE_ENTITY,
            $response->getStatusCode(),
        );

        self::assertFalse($data['success']);
        self::assertNull($data['data']);
    }

    public function testCrearPersonaAmbImatgeInexistentRetorna404(): void
    {
        $this->autenticar('admin');

        $this->enviarPeticioCrearPersona([
            'sexe' => 'home',
            'imatge_id' => Uuid::uuid7()->toString(),
        ]);

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_NOT_FOUND,
            $response->getStatusCode(),
        );

        self::assertFalse($data['success']);
        self::assertNull($data['data']);
    }

    public function testCrearPersonaAmbIdentificadorImatgeInvalidRetorna422(): void
    {
        $this->autenticar('admin');

        $this->enviarPeticioCrearPersona([
            'sexe' => 'home',
            'imatge_id' => 'identificador-invalid',
        ]);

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
    private function enviarPeticioCrearPersona(?array $payload = null): void
    {
        $this->client->request(
            'POST',
            '/api/persona',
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

    /**
     * @param array<string, mixed> $payload
     */
    private function enviarPeticioCrearPersonaAmbImatge(
        array $payload,
    ): void {
        $sourcePath = tempnam(
            sys_get_temp_dir(),
            'elliot-api-persona-test-',
        );

        self::assertNotFalse($sourcePath);

        // JPEG mínim identificable per finfo.
        $jpeg = "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01\x01"
            ."\x00\x00\x01\x00\x01\x00\x00\xFF\xD9";

        file_put_contents($sourcePath, $jpeg);

        try {
            $this->client->request(
                'POST',
                '/api/persona',
                $payload,
                [
                    'img_upload' => new UploadedFile(
                        $sourcePath,
                        'persona.jpg',
                        'image/jpeg',
                        null,
                        true,
                    ),
                ],
            );
        } finally {
            if (is_file($sourcePath)) {
                unlink($sourcePath);
            }
        }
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
