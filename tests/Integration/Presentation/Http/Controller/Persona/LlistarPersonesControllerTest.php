<?php

declare(strict_types=1);

namespace Tests\Integration\Presentation\Http\Controller\Persona;

use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\Repository\ImatgeRepository;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Persona\Entity\Persona;
use App\Domain\Persona\Enum\Sexe;
use App\Domain\Persona\Repository\PersonaRepository;
use App\Domain\Persona\ValueObject\DataBiografica;
use App\Domain\Persona\ValueObject\PersonaUuid;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\ParameterType;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

final class LlistarPersonesControllerTest extends WebTestCase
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

    public function testLlistarPersonesSenseJwtRetornaLlistatIPaginacio(): void
    {
        $imatgeId = $this->crearImatge();

        $this->crearPersona($imatgeId, 'Persona AAA', 'Cognoms A');
        $this->crearPersona($imatgeId, 'Persona MMM', 'Cognoms M');
        $this->crearPersona($imatgeId, 'Persona ZZZ', 'Cognoms Z');

        // Obtenim les dues primeres persones segons l'ordre real del llistat.
        $expectedIds = $this->obtenirIdsOrdenats(2, 0);

        self::assertCount(2, $expectedIds);

        // Assignem els grups a una persona que sabem que serà a la primera pàgina.
        $personaPrimeraPaginaId = $expectedIds[0];

        $grupEscriptorsId = $this->crearGrup('Escriptors');
        $grupHistoriadorsId = $this->crearGrup('Historiadors');

        $this->assignarGrup(
            $personaPrimeraPaginaId,
            $grupEscriptorsId,
        );

        $this->assignarGrup(
            $personaPrimeraPaginaId,
            $grupHistoriadorsId,
        );

        // Comprovem que les dues relacions s'han inserit correctament.
        $relacions = $this->connection->fetchAllAssociative(
            'SELECT
        HEX(r.persona_id) AS persona_id,
        HEX(r.grup_id) AS grup_id,
        g.grup_ca
    FROM db_persones_grups_relacions r
    INNER JOIN db_persones_grups g ON g.id = r.grup_id
    WHERE r.persona_id = ?
      AND r.grup_id IN (?, ?)',
            [
                PersonaUuid::fromString($personaPrimeraPaginaId)->toBytes(),
                Uuid::fromString($grupEscriptorsId)->getBytes(),
                Uuid::fromString($grupHistoriadorsId)->getBytes(),
            ],
            [
                ParameterType::BINARY,
                ParameterType::BINARY,
                ParameterType::BINARY,
            ],
        );

        self::assertCount(2, $relacions);

        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/persones?page=1&limit=2',
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
            (string) $response->getContent(),
        );

        self::assertTrue($data['success']);

        $persones = $data['data']['persones'];
        $pagination = $data['meta']['pagination'];

        self::assertIsArray($persones);
        self::assertCount(2, $persones);

        self::assertSame(1, $pagination['page']);
        self::assertSame(2, $pagination['limit']);

        $total = (int) $this->connection->fetchOne(
            'SELECT COUNT(*) FROM db_persones',
        );

        self::assertSame($total, $pagination['total']);

        self::assertSame(
            (int) ceil($total / 2),
            $pagination['total_pages'],
        );

        self::assertSame(
            $expectedIds,
            array_column($persones, 'id'),
        );

        // La primera persona de la pàgina ha de contenir els grups assignats.
        self::assertSame(
            $personaPrimeraPaginaId,
            $persones[0]['id'],
        );

        self::assertArrayHasKey('grups', $persones[0]);
        self::assertIsArray($persones[0]['grups']);

        // Ignorem altres grups que puguin existir prèviament a la base de proves.
        $grupsDelTest = array_values(array_filter(
            $persones[0]['grups'],
            static fn (array $grup): bool => in_array(
                $grup['id'],
                [$grupEscriptorsId, $grupHistoriadorsId],
                true,
            ),
        ));

        self::assertCount(2, $grupsDelTest);

        self::assertEqualsCanonicalizing(
            [
                [
                    'id' => $grupEscriptorsId,
                    'nom' => 'Escriptors',
                ],
                [
                    'id' => $grupHistoriadorsId,
                    'nom' => 'Historiadors',
                ],
            ],
            $grupsDelTest,
        );

        // Totes les persones de la pàgina han de tenir el camp grups.
        foreach ($persones as $persona) {
            self::assertArrayHasKey('grups', $persona);
            self::assertIsArray($persona['grups']);
        }
    }

    public function testLlistarPersonesRetornaLaSegonaPagina(): void
    {
        $imatgeId = $this->crearImatge();

        $this->crearPersona($imatgeId, 'Persona paginació A', 'Test');
        $this->crearPersona($imatgeId, 'Persona paginació B', 'Test');
        $this->crearPersona($imatgeId, 'Persona paginació C', 'Test');

        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/persones?page=2&limit=2',
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
            (string) $response->getContent(),
        );

        self::assertTrue($data['success']);

        $persones = $data['data']['persones'];
        $pagination = $data['meta']['pagination'];

        self::assertIsArray($persones);
        self::assertNotEmpty($persones);
        self::assertLessThanOrEqual(2, count($persones));

        self::assertSame(2, $pagination['page']);
        self::assertSame(2, $pagination['limit']);

        $total = (int) $this->connection->fetchOne(
            'SELECT COUNT(*) FROM db_persones',
        );

        self::assertSame($total, $pagination['total']);

        self::assertSame(
            (int) ceil($total / 2),
            $pagination['total_pages'],
        );

        $expectedIds = $this->obtenirIdsOrdenats(2, 2);

        self::assertSame(
            $expectedIds,
            array_column($persones, 'id'),
        );

        foreach ($persones as $persona) {
            self::assertArrayHasKey('grups', $persona);
            self::assertIsArray($persona['grups']);
        }
    }

    public function testLlistarPersonesAmbPaginaInvalidaRetorna400(): void
    {
        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/persones?page=0&limit=20',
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

    public function testLlistarPersonesAmbLimitSuperiorAlMaximRetorna400(): void
    {
        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/persones?page=1&limit=101',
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

    public function testLlistarPersonesFiltraPerGrup(): void
    {
        $imatgeId = $this->crearImatge();

        $personaA = $this->crearPersona(
            $imatgeId,
            'Persona grup A',
            'Test',
        );

        $personaB = $this->crearPersona(
            $imatgeId,
            'Persona grup B',
            'Test',
        );

        $personaC = $this->crearPersona(
            $imatgeId,
            'Persona sense grup',
            'Test',
        );

        $grupId = $this->crearGrup('Grup exclusiu test');

        $this->assignarGrup($personaA, $grupId);
        $this->assignarGrup($personaB, $grupId);

        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/persones?grup_id='.$grupId,
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
            (string) $response->getContent(),
        );

        self::assertTrue($data['success']);

        $persones = $data['data']['persones'];
        $pagination = $data['meta']['pagination'];

        self::assertCount(2, $persones);

        $ids = array_column($persones, 'id');

        self::assertEqualsCanonicalizing(
            [$personaA, $personaB],
            $ids,
        );

        self::assertNotContains($personaC, $ids);

        self::assertSame(2, $pagination['total']);
        self::assertSame(1, $pagination['total_pages']);

        foreach ($persones as $persona) {
            self::assertNotEmpty($persona['grups']);

            self::assertContains(
                $grupId,
                array_column($persona['grups'], 'id'),
            );
        }
    }

    public function testLlistarPersonesFiltradesPerGrupRespectaLaPaginacio(): void
    {
        $imatgeId = $this->crearImatge();

        $personaA = $this->crearPersona(
            $imatgeId,
            'Persona paginada grup A',
            'Test',
        );

        $personaB = $this->crearPersona(
            $imatgeId,
            'Persona paginada grup B',
            'Test',
        );

        $personaC = $this->crearPersona(
            $imatgeId,
            'Persona paginada grup C',
            'Test',
        );

        $grupId = $this->crearGrup('Grup paginació test');

        $this->assignarGrup($personaA, $grupId);
        $this->assignarGrup($personaB, $grupId);
        $this->assignarGrup($personaC, $grupId);

        $expectedIds = $this->obtenirIdsOrdenatsPerGrup(
            $grupId,
            2,
            0,
        );

        self::assertCount(2, $expectedIds);

        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/persones?page=1&limit=2&grup_id='.$grupId,
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
            (string) $response->getContent(),
        );

        self::assertTrue($data['success']);

        $persones = $data['data']['persones'];
        $pagination = $data['meta']['pagination'];

        self::assertCount(2, $persones);

        self::assertSame(
            $expectedIds,
            array_column($persones, 'id'),
        );

        self::assertSame(1, $pagination['page']);
        self::assertSame(2, $pagination['limit']);
        self::assertSame(3, $pagination['total']);
        self::assertSame(2, $pagination['total_pages']);

        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/persones?page=2&limit=2&grup_id='.$grupId,
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
            (string) $response->getContent(),
        );

        self::assertTrue($data['success']);

        $persones = $data['data']['persones'];
        $pagination = $data['meta']['pagination'];

        self::assertCount(1, $persones);

        self::assertSame(
            [$personaC],
            array_column($persones, 'id'),
        );

        self::assertSame(2, $pagination['page']);
        self::assertSame(3, $pagination['total']);
        self::assertSame(2, $pagination['total_pages']);
    }

    public function testLlistarPersonesAmbGrupIdInvalidRetorna400(): void
    {
        $this->client->getCookieJar()->clear();

        $this->client->request(
            'GET',
            '/api/persones?grup_id=uuid-invalid',
        );

        $response = $this->client->getResponse();
        $data = $this->respostaJson();

        self::assertSame(
            Response::HTTP_BAD_REQUEST,
            $response->getStatusCode(),
            (string) $response->getContent(),
        );

        self::assertFalse($data['success']);
        self::assertNull($data['data']);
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

    private function crearPersona(
        string $imatgeId,
        string $nom,
        string $cognoms,
    ): string {
        $personaId = PersonaUuid::fromString(
            Uuid::uuid7()->toString(),
        );

        $persona = new Persona(
            id: $personaId,
            nom: $nom,
            cognoms: $cognoms,
            slug: 'persona-llistat-'.$personaId->toString(),
            sexe: Sexe::DONA,
            dataNaixement: new DataBiografica(1, 1, 1980),
            dataDefuncio: new DataBiografica(null, null, null),
            paisAutorId: null,
            imatgeId: ImatgeId::fromString($imatgeId),
            ciutatNaixementId: null,
            ciutatDefuncioId: null,
            web: null,
            descripcio: null,
            createdAt: new \DateTimeImmutable('2026-01-01 10:00:00'),
            updatedAt: new \DateTimeImmutable('2026-01-01 10:00:00'),
        );

        $repository = static::getContainer()->get(
            PersonaRepository::class,
        );

        self::assertInstanceOf(
            PersonaRepository::class,
            $repository,
        );

        $repository->create($persona);

        return $personaId->toString();
    }

    private function crearGrup(string $nom): string
    {
        $grupId = Uuid::uuid7()->toString();

        $this->connection->insert(
            'db_persones_grups',
            [
                'id' => Uuid::fromString($grupId)->getBytes(),
                'grup_ca' => $nom,
            ],
            [
                'id' => ParameterType::BINARY,
                'grup_ca' => ParameterType::STRING,
            ],
        );

        return $grupId;
    }

    private function assignarGrup(
        string $personaId,
        string $grupId,
    ): void {
        $this->connection->insert(
            'db_persones_grups_relacions',
            [
                'id' => Uuid::uuid7()->getBytes(),
                'persona_id' => PersonaUuid::fromString($personaId)->toBytes(),
                'grup_id' => Uuid::fromString($grupId)->getBytes(),
            ],
            [
                'id' => ParameterType::BINARY,
                'persona_id' => ParameterType::BINARY,
                'grup_id' => ParameterType::BINARY,
            ],
        );
    }

    /**
     * @return list<string>
     */
    private function obtenirIdsOrdenats(int $limit, int $offset): array
    {
        $rows = $this->connection->fetchAllAssociative(
            'SELECT id
             FROM db_persones
             ORDER BY nom ASC, cognoms ASC, id ASC
             LIMIT :limit OFFSET :offset',
            [
                'limit' => $limit,
                'offset' => $offset,
            ],
            [
                'limit' => ParameterType::INTEGER,
                'offset' => ParameterType::INTEGER,
            ],
        );

        return array_map(
            static fn (array $row): string => Uuid::fromBytes($row['id'])->toString(),
            $rows,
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

    /**
     * @return list<string>
     */
    private function obtenirIdsOrdenatsPerGrup(
        string $grupId,
        int $limit,
        int $offset,
    ): array {
        $rows = $this->connection->fetchAllAssociative(
            'SELECT p.id
         FROM db_persones p
         WHERE EXISTS (
             SELECT 1
             FROM db_persones_grups_relacions r
             WHERE r.persona_id = p.id
               AND r.grup_id = ?
         )
         ORDER BY p.nom ASC, p.cognoms ASC, p.id ASC
         LIMIT ? OFFSET ?',
            [
                Uuid::fromString($grupId)->getBytes(),
                $limit,
                $offset,
            ],
            [
                ParameterType::BINARY,
                ParameterType::INTEGER,
                ParameterType::INTEGER,
            ],
        );

        return array_map(
            static fn (array $row): string => Uuid::fromBytes($row['id'])->toString(),
            $rows,
        );
    }
}
