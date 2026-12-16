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

final class CrearImatgeControllerTest extends WebTestCase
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
            'Los tests HTTP deben ejecutarse exclusivamente contra la base de datos de pruebas.'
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
                ['.', '..']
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

    public function testCrearImatgeSenseJwtRetorna401(): void
    {
        $this->client->getCookieJar()->clear();

        $this->enviarPeticioCrearImatge();

        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    public function testCrearImatgeAmbUsuariNormalRetorna403(): void
    {
        $this->autenticar('user');

        $this->enviarPeticioCrearImatge();

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    public function testCrearImatgeAmbAdministrador(): void
    {
        $this->autenticar('admin');

        $this->enviarPeticioCrearImatge(
            nom: 'Imatge d’integració',
            tipus: 'persona',
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        $imatge = $data['data']['imatge'] ?? null;

        if (is_array($imatge) && is_string($imatge['id'] ?? null)) {

            $this->fitxersDesats[] = self::STORAGE_PATH
                .DIRECTORY_SEPARATOR
                .'persona'
                .DIRECTORY_SEPARATOR
                .$imatge['fitxer']
                .'.jpg';

        }

        self::assertSame(
            Response::HTTP_CREATED,
            $response->getStatusCode()
        );

        self::assertTrue($data['success']);
        self::assertSame(
            'Imatge d’integració',
            $imatge['imatge']
        );

        self::assertSame('imatge-d-integracio', $imatge['fitxer']);
        self::assertNotSame($imatge['id'], $imatge['fitxer']);

        self::assertSame('jpg', $imatge['extension']);
        self::assertSame('persona', $imatge['tipus']);
        self::assertNull($imatge['data_imatge']);
        self::assertNull($imatge['any']);

        self::assertFileExists($this->fitxersDesats[0]);

        $row = $this->connection->fetchAssociative(
            'SELECT * FROM db_img WHERE id = :id',
            [
                'id' => Uuid::fromString($imatge['id'])->getBytes(),
            ]
        );

        self::assertIsArray($row);
        self::assertSame('Imatge d’integració', $row['imatge']);
        self::assertSame('persona', $row['tipus']);
        self::assertSame('jpg', $row['extension']);
        self::assertSame('imatge-d-integracio', $row['fitxer']);

    }

    public function testCrearImatgeSenseFitxerRetorna400(): void
    {
        $this->autenticar('admin');

        $this->client->request(
            'POST',
            '/api/imatge',
            [
                'imatge' => 'Imatge sense fitxer',
                'tipus' => 'persona',
            ]
        );

        self::assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    private function enviarPeticioCrearImatge(
        string $nom = 'Imatge de prova',
        string $tipus = 'persona',
    ): void {
        $sourcePath = tempnam(
            sys_get_temp_dir(),
            'elliot-api-test-'
        );

        self::assertNotFalse($sourcePath);

        // JPEG mínim identificable per finfo.
        $jpeg = "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01\x01"
            ."\x00\x00\x01\x00\x01\x00\x00\xFF\xD9";

        file_put_contents($sourcePath, $jpeg);

        try {
            $this->client->request(
                'POST',
                '/api/imatge',
                [
                    'imatge' => $nom,
                    'tipus' => $tipus,
                ],
                [
                    'fitxer' => new UploadedFile(
                        $sourcePath,
                        'imatge.jpg',
                        'image/jpeg',
                        null,
                        true,
                    ),
                ]
            );
        } finally {
            if (is_file($sourcePath)) {
                unlink($sourcePath);
            }
        }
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
