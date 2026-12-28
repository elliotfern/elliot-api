<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Persona\Entity;

use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Pais\ValueObject\PaisId;
use App\Domain\Persona\Entity\Persona;
use App\Domain\Persona\Enum\Sexe;
use App\Domain\Persona\ValueObject\DataBiografica;
use App\Domain\Persona\ValueObject\PersonaUuid;
use PHPUnit\Framework\TestCase;

final class PersonaTest extends TestCase
{
    private PersonaUuid $personaId;
    private PaisId $paisId;
    private ImatgeId $imatgeId;
    private CiutatId $ciutatId;
    private \DateTimeImmutable $createdAt;
    private \DateTimeImmutable $updatedAt;
    private Persona $persona;

    protected function setUp(): void
    {
        $this->personaId = PersonaUuid::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a1'
        );

        $this->paisId = PaisId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a2'
        );

        $this->imatgeId = ImatgeId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a3'
        );

        $this->ciutatId = CiutatId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a4'
        );

        $this->createdAt = new \DateTimeImmutable('2026-01-01 10:00:00');
        $this->updatedAt = new \DateTimeImmutable('2026-01-01 10:00:00');

        $this->persona = $this->crearPersona(
            paisAutorId: $this->paisId,
            ciutatNaixementId: $this->ciutatId,
            ciutatDefuncioId: $this->ciutatId,
        );
    }

    public function testGetters(): void
    {
        self::assertSame($this->personaId, $this->persona->id());
        self::assertSame('Joan', $this->persona->nom());
        self::assertSame('Garcia', $this->persona->cognoms());
        self::assertSame('joan-garcia', $this->persona->slug());
        self::assertSame(Sexe::HOME, $this->persona->sexe());
        self::assertSame(18, $this->persona->dataNaixement()->dia());
        self::assertSame(7, $this->persona->dataNaixement()->mes());
        self::assertSame(1936, $this->persona->dataNaixement()->any());
        self::assertTrue($this->persona->dataDefuncio()->esDesconeguda());
        self::assertSame($this->paisId, $this->persona->paisAutorId());
        self::assertSame($this->imatgeId, $this->persona->imatgeId());
        self::assertSame($this->ciutatId, $this->persona->ciutatNaixementId());
        self::assertSame($this->ciutatId, $this->persona->ciutatDefuncioId());
        self::assertSame('https://example.com', $this->persona->web());
        self::assertSame('Descripció de la persona', $this->persona->descripcio());
        self::assertSame($this->createdAt, $this->persona->createdAt());
        self::assertSame($this->updatedAt, $this->persona->updatedAt());
    }

    public function testConstructorNormalizesOptionalTextFields(): void
    {
        $persona = $this->crearPersona(
            nom: '  Joan  ',
            cognoms: '  Garcia  ',
            slug: '  joan-garcia  ',
            web: '  https://example.com  ',
            descripcio: '  Descripció  ',
        );

        self::assertSame('Joan', $persona->nom());
        self::assertSame('Garcia', $persona->cognoms());
        self::assertSame('joan-garcia', $persona->slug());
        self::assertSame('https://example.com', $persona->web());
        self::assertSame('Descripció', $persona->descripcio());
    }

    public function testConstructorConvertsEmptyOptionalTextToNull(): void
    {
        $persona = $this->crearPersona(
            nom: '   ',
            cognoms: '',
            slug: ' ',
            web: '',
            descripcio: '   ',
        );

        self::assertNull($persona->nom());
        self::assertNull($persona->cognoms());
        self::assertNull($persona->slug());
        self::assertNull($persona->web());
        self::assertNull($persona->descripcio());
    }

    public function testOptionalFieldsCanBeNull(): void
    {
        $persona = $this->crearPersona(
            nom: null,
            cognoms: null,
            slug: null,
            paisAutorId: null,
            ciutatNaixementId: null,
            ciutatDefuncioId: null,
            web: null,
            descripcio: null,
        );

        self::assertNull($persona->nom());
        self::assertNull($persona->cognoms());
        self::assertNull($persona->slug());
        self::assertNull($persona->paisAutorId());
        self::assertNull($persona->ciutatNaixementId());
        self::assertNull($persona->ciutatDefuncioId());
        self::assertNull($persona->web());
        self::assertNull($persona->descripcio());
    }

    public function testChangeNom(): void
    {
        $this->persona->changeNom('Maria');

        self::assertSame('Maria', $this->persona->nom());
        self::assertNotSame($this->updatedAt, $this->persona->updatedAt());
    }

    public function testChangeNomCanSetNull(): void
    {
        $this->persona->changeNom(null);

        self::assertNull($this->persona->nom());
    }

    public function testChangeCognoms(): void
    {
        $this->persona->changeCognoms('Garcia López');

        self::assertSame('Garcia López', $this->persona->cognoms());
    }

    public function testChangeSlug(): void
    {
        $this->persona->changeSlug('nou-slug');

        self::assertSame('nou-slug', $this->persona->slug());
    }

    public function testChangeSexe(): void
    {
        $this->persona->changeSexe(Sexe::DONA);

        self::assertSame(Sexe::DONA, $this->persona->sexe());
    }

    public function testChangeDataNaixement(): void
    {
        $data = new DataBiografica(20, 5, 1940);

        $this->persona->changeDataNaixement($data);

        self::assertSame($data, $this->persona->dataNaixement());
    }

    public function testChangeDataDefuncio(): void
    {
        $data = new DataBiografica(12, 3, 2001);

        $this->persona->changeDataDefuncio($data);

        self::assertSame($data, $this->persona->dataDefuncio());
    }

    public function testChangePaisAutorId(): void
    {
        $nouPaisId = PaisId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a5'
        );

        $this->persona->changePaisAutorId($nouPaisId);

        self::assertSame($nouPaisId, $this->persona->paisAutorId());
    }

    public function testChangePaisAutorIdCanSetNull(): void
    {
        $this->persona->changePaisAutorId(null);

        self::assertNull($this->persona->paisAutorId());
    }

    public function testChangeImatgeId(): void
    {
        $novaImatgeId = ImatgeId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a6'
        );

        $this->persona->changeImatgeId($novaImatgeId);

        self::assertSame($novaImatgeId, $this->persona->imatgeId());
    }

    public function testChangeCiutatNaixementId(): void
    {
        $novaCiutatId = CiutatId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a7'
        );

        $this->persona->changeCiutatNaixementId($novaCiutatId);

        self::assertSame($novaCiutatId, $this->persona->ciutatNaixementId());
    }

    public function testChangeCiutatDefuncioId(): void
    {
        $novaCiutatId = CiutatId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a8'
        );

        $this->persona->changeCiutatDefuncioId($novaCiutatId);

        self::assertSame($novaCiutatId, $this->persona->ciutatDefuncioId());
    }

    public function testChangeWeb(): void
    {
        $this->persona->changeWeb('https://new-example.com');

        self::assertSame(
            'https://new-example.com',
            $this->persona->web()
        );
    }

    public function testChangeDescripcio(): void
    {
        $this->persona->changeDescripcio('Nova descripció');

        self::assertSame(
            'Nova descripció',
            $this->persona->descripcio()
        );
    }

    public function testChangingAFieldToItsCurrentValueDoesNotUpdateTimestamp(): void
    {
        $this->persona->changeNom('Joan');

        self::assertSame($this->updatedAt, $this->persona->updatedAt());
    }

    private function crearPersona(
        ?string $nom = 'Joan',
        ?string $cognoms = 'Garcia',
        ?string $slug = 'joan-garcia',
        ?PaisId $paisAutorId = null,
        ?CiutatId $ciutatNaixementId = null,
        ?CiutatId $ciutatDefuncioId = null,
        ?string $web = 'https://example.com',
        ?string $descripcio = 'Descripció de la persona',
    ): Persona {
        return new Persona(
            $this->personaId,
            $nom,
            $cognoms,
            $slug,
            Sexe::HOME,
            new DataBiografica(18, 7, 1936),
            new DataBiografica(null, null, null),
            $paisAutorId,
            $this->imatgeId,
            $ciutatNaixementId,
            $ciutatDefuncioId,
            $web,
            $descripcio,
            $this->createdAt,
            $this->updatedAt,
        );
    }
}
