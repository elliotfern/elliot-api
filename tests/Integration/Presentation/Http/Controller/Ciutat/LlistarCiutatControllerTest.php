<?php

declare(strict_types=1);

namespace Tests\Integration\Presentation\Http\Controller\Ciutat;

use Doctrine\DBAL\Connection;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

final class LlistarCiutatControllerTest extends WebTestCase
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

    public function testLlistarCiutatsSenseAutenticacioRetorna200(): void
    {
        $this->client->request('GET', '/api/ciutat');

        self::assertResponseStatusCodeSame(Response::HTTP_OK);

        $response = $this->respostaJson();

        self::assertTrue($response['success']);
        self::assertSame(
            'Obtenció de dades correctament.',
            $response['message']
        );
        self::assertIsArray($response['data']);
        self::assertIsArray($response['meta']);
        self::assertSame(
            count($response['data']),
            $response['meta']['total']
        );
    }

    public function testLlistarCiutatsInclouElPaisAssociat(): void
    {
        $paisId = $this->crearPais('País llistat test');

        $ciutatId = $this->crearCiutat(
            ciutat: 'Terrassa test',
            descripcio: 'Descripció de Terrassa',
            paisId: $paisId,
        );

        $this->client->request('GET', '/api/ciutat');

        self::assertResponseIsSuccessful();

        $response = $this->respostaJson();

        $ciutat = $this->trobarCiutat(
            $response['data'],
            $ciutatId
        );

        self::assertNotNull($ciutat);
        self::assertSame('Terrassa test', $ciutat['ciutat']);
        self::assertSame(
            'Descripció de Terrassa',
            $ciutat['descripcio']
        );
        self::assertSame($paisId, $ciutat['pais']['id']);
        self::assertSame(
            'País llistat test',
            $ciutat['pais']['pais']
        );
    }

    public function testLlistarCiutatsOrdenadesAlfabeticament(): void
    {
        $paisId = $this->crearPais('País ordenació test');

        $this->crearCiutat(
            ciutat: 'Zaragoza test',
            descripcio: 'Descripció Zaragoza',
            paisId: $paisId,
        );

        $this->crearCiutat(
            ciutat: 'Barcelona test',
            descripcio: 'Descripció Barcelona',
            paisId: $paisId,
        );

        $this->crearCiutat(
            ciutat: 'Madrid test',
            descripcio: 'Descripció Madrid',
            paisId: $paisId,
        );

        $this->client->request('GET', '/api/ciutat');

        self::assertResponseIsSuccessful();

        $response = $this->respostaJson();

        $noms = array_column($response['data'], 'ciutat');

        $posicions = [];

        foreach (
            [
                'Barcelona test',
                'Madrid test',
                'Zaragoza test',
            ] as $nom
        ) {
            $posicio = array_search($nom, $noms, true);

            self::assertNotFalse($posicio);

            $posicions[] = $posicio;
        }

        self::assertSame(
            $posicions,
            array_values($posicions)
        );

        self::assertSame(
            $posicions,
            array_values($posicions)
        );

        self::assertLessThan($posicions[1], $posicions[0]);
        self::assertLessThan($posicions[2], $posicions[1]);
    }

    public function testLlistarCiutatsRetornaTotalCorrecte(): void
    {
        $paisId = $this->crearPais('País total test');

        $this->crearCiutat(
            ciutat: 'Ciutat total A',
            descripcio: 'Descripció A',
            paisId: $paisId,
        );

        $this->crearCiutat(
            ciutat: 'Ciutat total B',
            descripcio: 'Descripció B',
            paisId: $paisId,
        );

        $this->client->request('GET', '/api/ciutat');

        self::assertResponseIsSuccessful();

        $response = $this->respostaJson();

        self::assertSame(
            count($response['data']),
            $response['meta']['total']
        );
    }

    private function crearPais(string $nom): string
    {
        $id = Uuid::uuid7();

        $this->connection->insert('db_geo_paisos', [
            'id' => $id->getBytes(),
            'pais' => $nom,
        ]);

        return $id->toString();
    }

    private function crearCiutat(
        string $ciutat,
        string $descripcio,
        string $paisId,
    ): string {
        $id = Uuid::uuid7();

        $ara = (new \DateTimeImmutable())->format('Y-m-d H:i:s');

        $this->connection->insert('db_geo_ciutats', [
            'id' => $id->getBytes(),
            'ciutat' => $ciutat,
            'descripcio' => $descripcio,
            'pais_id' => Uuid::fromString($paisId)->getBytes(),
            'created_at' => $ara,
            'updated_at' => $ara,
        ]);

        return $id->toString();
    }

    /**
     * @param array<int, array<string, mixed>> $ciutats
     *
     * @return array<string, mixed>|null
     */
    private function trobarCiutat(
        array $ciutats,
        string $id,
    ): ?array {
        foreach ($ciutats as $ciutat) {
            if ($ciutat['id'] === $id) {
                return $ciutat;
            }
        }

        return null;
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
