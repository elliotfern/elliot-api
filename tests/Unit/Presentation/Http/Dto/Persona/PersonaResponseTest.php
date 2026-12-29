<?php

declare(strict_types=1);

namespace Tests\Unit\Presentation\Http\Dto\Persona;

use App\Application\Persona\ReadModel\PersonaDetallada;
use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Pais\Entity\Pais;
use App\Domain\Pais\ValueObject\PaisId;
use App\Domain\Persona\Entity\Persona;
use App\Domain\Persona\Enum\Sexe;
use App\Domain\Persona\ValueObject\DataBiografica;
use App\Domain\Persona\ValueObject\PersonaUuid;
use App\Presentation\Http\Dto\Persona\PersonaResponse;
use PHPUnit\Framework\TestCase;

final class PersonaResponseTest extends TestCase
{
    private const string PERSONA_UUID = '019b8f4a-7c2d-7a31-9b52-123456789abc';
    private const string IMATGE_UUID = '019b8f4a-7c2d-7a31-9b52-123456789abe';
    private const string PAIS_AUTOR_UUID = '019b8f4a-7c2d-7a31-9b52-123456789ab1';
    private const string PAIS_NAIXEMENT_UUID = '019b8f4a-7c2d-7a31-9b52-123456789ab2';
    private const string PAIS_DEFUNCIO_UUID = '019b8f4a-7c2d-7a31-9b52-123456789ab3';
    private const string CIUTAT_NAIXEMENT_UUID = '019b8f4a-7c2d-7a31-9b52-123456789ab4';
    private const string CIUTAT_DEFUNCIO_UUID = '019b8f4a-7c2d-7a31-9b52-123456789ab5';

    public function testFromEntityConservaElsCampsOriginalsISenseRelacions(): void
    {
        $persona = $this->crearPersona();

        $response = PersonaResponse::fromEntity($persona);
        $data = $response->toArray();

        self::assertSame(self::PERSONA_UUID, $data['id']);
        self::assertSame('John', $data['nom']);
        self::assertSame('Doe', $data['cognoms']);
        self::assertSame('john-doe', $data['slug']);
        self::assertSame(Sexe::HOME->value, $data['sexe']);

        self::assertSame(15, $data['dia_naixement']);
        self::assertSame(6, $data['mes_naixement']);
        self::assertSame(1980, $data['any_naixement']);

        self::assertNull($data['dia_defuncio']);
        self::assertNull($data['mes_defuncio']);
        self::assertNull($data['any_defuncio']);

        self::assertNull($data['pais_autor_id']);
        self::assertSame(self::IMATGE_UUID, $data['imatge_id']);
        self::assertNull($data['ciutat_naixement_id']);
        self::assertNull($data['ciutat_defuncio_id']);

        self::assertSame('https://example.com', $data['web']);
        self::assertSame('Descripció de John Doe', $data['descripcio']);

        self::assertSame(
            '2026-01-01T10:00:00+00:00',
            $data['created_at'],
        );
        self::assertSame(
            '2026-01-02T10:00:00+00:00',
            $data['updated_at'],
        );

        self::assertNull($data['pais_autor']);
        self::assertNull($data['imatge']);
        self::assertNull($data['ciutat_naixement']);
        self::assertNull($data['ciutat_defuncio']);

        self::assertSame([], $data['grups']);
    }

    public function testFromReadModelTransformaTotesLesRelacions(): void
    {
        $persona = $this->crearPersonaAmbRelacions();

        $createdAt = new \DateTimeImmutable('2026-01-01T10:00:00+00:00');
        $updatedAt = new \DateTimeImmutable('2026-01-02T10:00:00+00:00');

        $imatge = new Imatge(
            ImatgeId::fromString(self::IMATGE_UUID),
            'john-doe',
            'John Doe',
            'jpg',
            ImatgeTipus::Persona,
            new \DateTimeImmutable('1980-06-15T00:00:00+00:00'),
            null,
            $createdAt,
            $updatedAt,
        );

        $paisAutor = new Pais(
            PaisId::fromString(self::PAIS_AUTOR_UUID),
            'País de l’autor',
            $createdAt,
            $updatedAt,
        );

        $paisNaixement = new Pais(
            PaisId::fromString(self::PAIS_NAIXEMENT_UUID),
            'País de naixement',
            $createdAt,
            $updatedAt,
        );

        $paisDefuncio = new Pais(
            PaisId::fromString(self::PAIS_DEFUNCIO_UUID),
            'País de defunció',
            $createdAt,
            $updatedAt,
        );

        $ciutatNaixement = new Ciutat(
            CiutatId::fromString(self::CIUTAT_NAIXEMENT_UUID),
            'Ciutat de naixement',
            'Descripció de la ciutat de naixement',
            PaisId::fromString(self::PAIS_NAIXEMENT_UUID),
            $createdAt,
            $updatedAt,
        );

        $ciutatDefuncio = new Ciutat(
            CiutatId::fromString(self::CIUTAT_DEFUNCIO_UUID),
            'Ciutat de defunció',
            'Descripció de la ciutat de defunció',
            PaisId::fromString(self::PAIS_DEFUNCIO_UUID),
            $createdAt,
            $updatedAt,
        );

        $readModel = new PersonaDetallada(
            persona: $persona,
            imatge: $imatge,
            paisAutor: $paisAutor,
            ciutatNaixement: $ciutatNaixement,
            paisNaixement: $paisNaixement,
            ciutatDefuncio: $ciutatDefuncio,
            paisDefuncio: $paisDefuncio,
            grups: [],
        );

        $data = PersonaResponse::fromReadModel($readModel)->toArray();

        self::assertSame(self::PERSONA_UUID, $data['id']);
        self::assertSame('John', $data['nom']);
        self::assertSame('Doe', $data['cognoms']);

        self::assertSame([
            'id' => self::PAIS_AUTOR_UUID,
            'pais' => 'País de l’autor',
        ], $data['pais_autor']);

        self::assertSame([
            'id' => self::IMATGE_UUID,
            'imatge' => 'John Doe',
            'fitxer' => 'john-doe',
            'extension' => 'jpg',
            'tipus' => 'persona',
            'data_imatge' => '1980-06-15T00:00:00+00:00',
            'any' => null,
            'date_created' => '2026-01-01T10:00:00+00:00',
            'date_modified' => '2026-01-02T10:00:00+00:00',
        ], $data['imatge']);

        self::assertSame([
            'id' => self::CIUTAT_NAIXEMENT_UUID,
            'ciutat' => 'Ciutat de naixement',
            'descripcio' => 'Descripció de la ciutat de naixement',
            'pais' => [
                'id' => self::PAIS_NAIXEMENT_UUID,
                'pais' => 'País de naixement',
            ],
        ], $data['ciutat_naixement']);

        self::assertSame([
            'id' => self::CIUTAT_DEFUNCIO_UUID,
            'ciutat' => 'Ciutat de defunció',
            'descripcio' => 'Descripció de la ciutat de defunció',
            'pais' => [
                'id' => self::PAIS_DEFUNCIO_UUID,
                'pais' => 'País de defunció',
            ],
        ], $data['ciutat_defuncio']);

        self::assertSame([], $data['grups']);
    }

    public function testFromReadModelGestionaRelacionsInexistents(): void
    {
        $persona = $this->crearPersona();

        $readModel = new PersonaDetallada(
            persona: $persona,
            imatge: null,
            paisAutor: null,
            ciutatNaixement: null,
            paisNaixement: null,
            ciutatDefuncio: null,
            paisDefuncio: null,
            grups: [],
        );

        $data = PersonaResponse::fromReadModel($readModel)->toArray();

        self::assertNull($data['pais_autor']);
        self::assertNull($data['imatge']);
        self::assertNull($data['ciutat_naixement']);
        self::assertNull($data['ciutat_defuncio']);
        self::assertSame([], $data['grups']);
    }

    private function crearPersona(): Persona
    {
        return new Persona(
            id: PersonaUuid::fromString(self::PERSONA_UUID),
            nom: 'John',
            cognoms: 'Doe',
            slug: 'john-doe',
            sexe: Sexe::HOME,
            dataNaixement: new DataBiografica(15, 6, 1980),
            dataDefuncio: new DataBiografica(null, null, null),
            paisAutorId: null,
            imatgeId: ImatgeId::fromString(self::IMATGE_UUID),
            ciutatNaixementId: null,
            ciutatDefuncioId: null,
            web: 'https://example.com',
            descripcio: 'Descripció de John Doe',
            createdAt: new \DateTimeImmutable('2026-01-01T10:00:00+00:00'),
            updatedAt: new \DateTimeImmutable('2026-01-02T10:00:00+00:00'),
        );
    }

    private function crearPersonaAmbRelacions(): Persona
    {
        return new Persona(
            id: PersonaUuid::fromString(self::PERSONA_UUID),
            nom: 'John',
            cognoms: 'Doe',
            slug: 'john-doe',
            sexe: Sexe::HOME,
            dataNaixement: new DataBiografica(15, 6, 1980),
            dataDefuncio: new DataBiografica(null, null, null),
            paisAutorId: PaisId::fromString(self::PAIS_AUTOR_UUID),
            imatgeId: ImatgeId::fromString(self::IMATGE_UUID),
            ciutatNaixementId: CiutatId::fromString(self::CIUTAT_NAIXEMENT_UUID),
            ciutatDefuncioId: CiutatId::fromString(self::CIUTAT_DEFUNCIO_UUID),
            web: 'https://example.com',
            descripcio: 'Descripció de John Doe',
            createdAt: new \DateTimeImmutable('2026-01-01T10:00:00+00:00'),
            updatedAt: new \DateTimeImmutable('2026-01-02T10:00:00+00:00'),
        );
    }
}
