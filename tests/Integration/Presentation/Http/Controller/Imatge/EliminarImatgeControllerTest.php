<?php

declare(strict_types=1);

namespace Tests\Integration\Presentation\Http\Controller\Imatge;

use App\Infrastructure\Security\FirebaseTokenService;
use Doctrine\DBAL\Connection;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\BrowserKit\Cookie;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Response;

final class EliminarImatgeControllerTest extends WebTestCase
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

    public function testEliminarImatgeSenseJwtRetorna401(): void
    {
        $this->client->getCookieJar()->clear();

        $this->client->request(
            'DELETE',
            '/api/imatge/'.Uuid::uuid7()->toString(),
        );

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    public function testEliminarImatgeAmbUsuariNormalRetorna403(): void
    {
        $this->autenticar('user');

        $this->client->request(
            'DELETE',
            '/api/imatge/'.Uuid::uuid7()->toString(),
        );

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    public function testEliminarImatgeAmbAdministrador(): void
    {
        $this->autenticar('admin');

        $imatgeInicial = $this->crearImatge();

        $imatgeId = $imatgeInicial['id'];
        $fitxer = $imatgeInicial['fitxer'];

        $rutaFitxer = $this->rutaFitxer('persona', $fitxer);

        self::assertFileExists($rutaFitxer);

        $this->client->request(
            'DELETE',
            '/api/imatge/'.$imatgeId,
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
        );

        self::assertTrue($data['success']);

        $row = $this->connection->fetchAssociative(
            'SELECT id FROM db_img WHERE id = :id',
            [
                'id' => Uuid::fromString($imatgeId)->getBytes(),
            ],
        );

        self::assertFalse($row);
        self::assertFileDoesNotExist($rutaFitxer);
    }

    public function testEliminarImatgeInexistentRetorna404(): void
    {
        $this->autenticar('admin');

        $imatgeId = Uuid::uuid7()->toString();

        $this->client->request(
            'DELETE',
            '/api/imatge/'.$imatgeId,
        );

        $data = $this->respostaJson();

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
        self::assertFalse($data['success']);
        self::assertNull($data['data']);
    }

    public function testEliminarImatgeAmbIdentificadorInvalidRetorna400(): void
    {
        $this->autenticar('admin');

        $this->client->request(
            'DELETE',
            '/api/imatge/identificador-invalid',
        );

        $data = $this->respostaJson();

        self::assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
        self::assertFalse($data['success']);
        self::assertNull($data['data']);
    }

    /**
     * @return array{id: string, fitxer: string}
     */
    private function crearImatge(): array
    {
        $sourcePath = tempnam(
            sys_get_temp_dir(),
            'elliot-api-test-',
        );

        self::assertNotFalse($sourcePath);

        // JPEG mínimo identificable por finfo.
        $jpeg = "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01\x01"
            ."\x00\x00\x01\x00\x01\x00\x00\xFF\xD9";

        self::assertNotFalse(file_put_contents($sourcePath, $jpeg));

        try {
            $this->client->request(
                'POST',
                '/api/imatge',
                [
                    'imatge' => 'Imatge per eliminar',
                    'tipus' => 'persona',
                ],
                [
                    'fitxer' => new UploadedFile(
                        $sourcePath,
                        'imatge.jpg',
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

        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);

        $data = $this->respostaJson();
        $imatge = $data['data']['imatge'] ?? null;

        self::assertIsArray($imatge);
        self::assertIsString($imatge['id'] ?? null);
        self::assertIsString($imatge['fitxer'] ?? null);

        $imatgeId = $imatge['id'];
        $fitxer = $imatge['fitxer'];

        $this->fitxersDesats[] = $this->rutaFitxer(
            'persona',
            $fitxer,
        );

        return [
            'id' => $imatgeId,
            'fitxer' => $fitxer,
        ];
    }

    private function rutaFitxer(string $tipus, string $fitxer): string
    {
        return self::STORAGE_PATH
            .DIRECTORY_SEPARATOR
            .$tipus
            .DIRECTORY_SEPARATOR
            .$fitxer
            .'.jpg';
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
