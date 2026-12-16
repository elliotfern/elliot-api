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

final class ActualitzarImatgeControllerTest extends WebTestCase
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

        foreach (['persona', 'blog'] as $tipus) {
            $directori = self::STORAGE_PATH
                .DIRECTORY_SEPARATOR
                .$tipus;

            if (
                is_dir($directori)
                && [] === array_diff(
                    scandir($directori) ?: [],
                    ['.', '..'],
                )
            ) {
                rmdir($directori);
            }
        }

        if (
            isset($this->connection)
            && $this->connection->isTransactionActive()
        ) {
            $this->connection->rollBack();
        }

        parent::tearDown();
    }

    public function testActualitzarImatgeSenseJwtRetorna401(): void
    {
        $this->client->getCookieJar()->clear();

        $this->client->request(
            'PUT',
            '/api/imatge/'.Uuid::uuid7()->toString(),
        );

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    public function testActualitzarImatgeAmbUsuariNormalRetorna403(): void
    {
        $this->autenticar('user');

        $this->client->request(
            'PUT',
            '/api/imatge/'.Uuid::uuid7()->toString(),
        );

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    public function testActualitzarImatgeAmbAdministrador(): void
    {
        $this->autenticar('admin');

        $imatgeInicial = $this->crearImatgeInicial(
            'Imatge original administrador',
        );

        $imatgeId = $imatgeInicial['id'];
        $fitxer = $imatgeInicial['fitxer'];

        $fitxerOriginal = $this->rutaFitxer('persona', $fitxer);

        self::assertFileExists($fitxerOriginal);

        $this->enviarPeticioActualitzarImatge($imatgeId);

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
        );

        self::assertTrue($data['success']);

        $imatge = $data['data']['imatge'] ?? null;

        self::assertIsArray($imatge);
        self::assertSame($imatgeId, $imatge['id']);
        self::assertSame('Imatge actualitzada', $imatge['imatge']);
        self::assertSame($fitxer, $imatge['fitxer']);
        self::assertSame('jpg', $imatge['extension']);
        self::assertSame('blog', $imatge['tipus']);
        self::assertSame('1939', (string) $imatge['any']);
        self::assertNull($imatge['data_imatge']);

        $fitxerNou = $this->rutaFitxer('blog', $fitxer);

        $this->fitxersDesats[] = $fitxerNou;

        self::assertFileExists($fitxerNou);
        self::assertFileDoesNotExist($fitxerOriginal);

        $row = $this->connection->fetchAssociative(
            'SELECT * FROM db_img WHERE id = :id',
            [
                'id' => Uuid::fromString($imatgeId)->getBytes(),
            ],
        );

        self::assertIsArray($row);
        self::assertSame('Imatge actualitzada', $row['imatge']);
        self::assertSame($fitxer, $row['fitxer']);
        self::assertSame('blog', $row['tipus']);
        self::assertSame('jpg', $row['extension']);
        self::assertSame(1939, (int) $row['any']);
        self::assertNull($row['dataImatge']);
    }

    public function testActualitzarImatgeSenseFitxerActualitzaLesMetadades(): void
    {
        $this->autenticar('admin');

        $imatgeInicial = $this->crearImatgeInicial(
            'Imatge original metadades',
        );

        $imatgeId = $imatgeInicial['id'];
        $fitxer = $imatgeInicial['fitxer'];

        $fitxerOriginal = $this->rutaFitxer('persona', $fitxer);

        self::assertFileExists($fitxerOriginal);

        $this->client->request(
            'PUT',
            '/api/imatge/'.$imatgeId,
            [
                'imatge' => 'Imatge modificada sense fitxer',
                'tipus' => 'persona',
                'any' => '1940',
            ],
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?: '',
        );

        self::assertTrue($data['success']);

        $imatge = $data['data']['imatge'] ?? null;

        self::assertIsArray($imatge);
        self::assertSame($imatgeId, $imatge['id']);
        self::assertSame('Imatge modificada sense fitxer', $imatge['imatge']);
        self::assertSame($fitxer, $imatge['fitxer']);
        self::assertSame('persona', $imatge['tipus']);
        self::assertSame(1940, (int) $imatge['any']);
        self::assertNull($imatge['data_imatge']);

        // El fitxer original ha de continuar intacte.
        self::assertFileExists($fitxerOriginal);

        $row = $this->connection->fetchAssociative(
            'SELECT * FROM db_img WHERE id = :id',
            [
                'id' => Uuid::fromString($imatgeId)->getBytes(),
            ],
        );

        self::assertIsArray($row);
        self::assertSame($fitxer, $row['fitxer']);
        self::assertSame('Imatge modificada sense fitxer', $row['imatge']);
        self::assertSame('persona', $row['tipus']);
        self::assertSame(1940, (int) $row['any']);
    }

    public function testActualitzarImatgeInexistentRetorna404(): void
    {
        $this->autenticar('admin');

        $imatgeId = Uuid::uuid7()->toString();

        $this->enviarPeticioActualitzarImatge($imatgeId);

        $data = $this->respostaJson();

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
        self::assertFalse($data['success']);
        self::assertNull($data['data']);
    }

    /**
     * @return array{id: string, fitxer: string}
     */
    private function crearImatgeInicial(string $nom): array
    {
        $this->enviarPeticioCrearImatge($nom);

        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);

        $data = $this->respostaJson();
        $imatge = $data['data']['imatge'] ?? null;

        self::assertIsArray($imatge);
        self::assertIsString($imatge['id'] ?? null);
        self::assertIsString($imatge['fitxer'] ?? null);

        $imatgeId = $imatge['id'];
        $fitxer = $imatge['fitxer'];

        $this->fitxersDesats[] = $this->rutaFitxer('persona', $fitxer);

        return [
            'id' => $imatgeId,
            'fitxer' => $fitxer,
        ];
    }

    private function enviarPeticioCrearImatge(string $nom): void
    {
        $sourcePath = $this->crearFitxerTemporal();

        try {
            $this->client->request(
                'POST',
                '/api/imatge',
                [
                    'imatge' => $nom,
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
    }

    private function enviarPeticioActualitzarImatge(string $id): void
    {
        $sourcePath = $this->crearFitxerTemporal();

        try {
            $this->client->request(
                'PUT',
                '/api/imatge/'.$id,
                [
                    'imatge' => 'Imatge actualitzada',
                    'tipus' => 'blog',
                    'any' => '1939',
                ],
                [
                    'fitxer' => new UploadedFile(
                        $sourcePath,
                        'imatge-nova.jpg',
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

    private function rutaFitxer(string $tipus, string $fitxer): string
    {
        return self::STORAGE_PATH
            .DIRECTORY_SEPARATOR
            .$tipus
            .DIRECTORY_SEPARATOR
            .$fitxer
            .'.jpg';
    }

    private function crearFitxerTemporal(): string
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

        return $sourcePath;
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
