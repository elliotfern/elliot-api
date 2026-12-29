<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Persona\UseCase;

use App\Application\Persona\ReadModel\PersonaDetallada;
use App\Application\Persona\UseCase\ObtenirPersonaUseCase;
use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Ciutat\Repository\CiutatRepository;
use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\Repository\ImatgeRepository;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Pais\Entity\Pais;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Pais\ValueObject\PaisId;
use App\Domain\Persona\Entity\Persona;
use App\Domain\Persona\Entity\PersonaGrup;
use App\Domain\Persona\Enum\Sexe;
use App\Domain\Persona\Repository\PersonaGrupRepository;
use App\Domain\Persona\Repository\PersonaRepository;
use App\Domain\Persona\ValueObject\DataBiografica;
use App\Domain\Persona\ValueObject\PersonaGrupId;
use App\Domain\Persona\ValueObject\PersonaUuid;
use App\Domain\Shared\Exception\NotFoundException;
use PHPUnit\Framework\TestCase;

final class ObtenirPersonaUseCaseTest extends TestCase
{
    private const string SLUG = 'john-doe';
    private const string UUID = '019b8f4a-7c2d-7a31-9b52-123456789abc';

    public function testObtePersonaCorrectament(): void
    {
        $persona = $this->crearPersona(
            PersonaUuid::fromString(self::UUID),
        );

        $personaRepository = $this->createMock(PersonaRepository::class);
        $grupRepository = $this->createMock(PersonaGrupRepository::class);
        $imatgeRepository = $this->createMock(ImatgeRepository::class);
        $paisRepository = $this->createMock(PaisRepository::class);
        $ciutatRepository = $this->createMock(CiutatRepository::class);

        $personaRepository
            ->expects(self::once())
            ->method('findBySlug')
            ->with(self::SLUG)
            ->willReturn($persona);

        $grupRepository
            ->expects(self::once())
            ->method('findByPersonaId')
            ->with($persona->id())
            ->willReturn([]);

        $imatgeRepository
            ->expects(self::once())
            ->method('findById')
            ->with($persona->imatgeId())
            ->willReturn(null);

        $paisRepository
            ->expects(self::never())
            ->method('findById');

        $ciutatRepository
            ->expects(self::never())
            ->method('findById');

        $useCase = new ObtenirPersonaUseCase(
            $personaRepository,
            $grupRepository,
            $imatgeRepository,
            $paisRepository,
            $ciutatRepository,
        );

        $resultat = $useCase->execute(self::SLUG);

        self::assertInstanceOf(PersonaDetallada::class, $resultat);
        self::assertSame($persona, $resultat->persona);
        self::assertSame(self::UUID, $resultat->persona->id()->toString());
        self::assertSame(self::SLUG, $resultat->persona->slug());
        self::assertSame('John', $resultat->persona->nom());
        self::assertSame('Doe', $resultat->persona->cognoms());
        self::assertSame(Sexe::HOME, $resultat->persona->sexe());

        self::assertNull($resultat->imatge);
        self::assertNull($resultat->paisAutor);
        self::assertNull($resultat->ciutatNaixement);
        self::assertNull($resultat->paisNaixement);
        self::assertNull($resultat->ciutatDefuncio);
        self::assertNull($resultat->paisDefuncio);
        self::assertSame([], $resultat->grups);
    }

    public function testLlanaExcepcioSiLaPersonaNoExisteix(): void
    {
        $personaRepository = $this->createMock(PersonaRepository::class);
        $grupRepository = $this->createMock(PersonaGrupRepository::class);
        $imatgeRepository = $this->createMock(ImatgeRepository::class);
        $paisRepository = $this->createMock(PaisRepository::class);
        $ciutatRepository = $this->createMock(CiutatRepository::class);

        $personaRepository
            ->expects(self::once())
            ->method('findBySlug')
            ->with(self::SLUG)
            ->willReturn(null);

        $grupRepository
            ->expects(self::never())
            ->method('findByPersonaId');

        $imatgeRepository
            ->expects(self::never())
            ->method('findById');

        $paisRepository
            ->expects(self::never())
            ->method('findById');

        $ciutatRepository
            ->expects(self::never())
            ->method('findById');

        $useCase = new ObtenirPersonaUseCase(
            $personaRepository,
            $grupRepository,
            $imatgeRepository,
            $paisRepository,
            $ciutatRepository,
        );

        $this->expectException(NotFoundException::class);
        $this->expectExceptionMessage('La persona indicada no existeix.');

        $useCase->execute(self::SLUG);
    }

    public function testRetornaLaPersonaIdentificadaPelSlugRebut(): void
    {
        $slug = 'albert-einstein';

        $persona = $this->crearPersona(
            PersonaUuid::fromString(self::UUID),
            $slug,
        );

        $personaRepository = $this->createMock(PersonaRepository::class);
        $grupRepository = $this->createMock(PersonaGrupRepository::class);
        $imatgeRepository = $this->createMock(ImatgeRepository::class);
        $paisRepository = $this->createStub(PaisRepository::class);
        $ciutatRepository = $this->createStub(CiutatRepository::class);

        $personaRepository
            ->expects(self::once())
            ->method('findBySlug')
            ->with($slug)
            ->willReturn($persona);

        $grupRepository
            ->expects(self::once())
            ->method('findByPersonaId')
            ->with($persona->id())
            ->willReturn([]);

        $imatgeRepository
            ->expects(self::once())
            ->method('findById')
            ->with($persona->imatgeId())
            ->willReturn(null);

        $useCase = new ObtenirPersonaUseCase(
            $personaRepository,
            $grupRepository,
            $imatgeRepository,
            $paisRepository,
            $ciutatRepository,
        );

        $resultat = $useCase->execute($slug);

        self::assertInstanceOf(PersonaDetallada::class, $resultat);
        self::assertSame($persona, $resultat->persona);
        self::assertSame($slug, $resultat->persona->slug());
        self::assertSame(self::UUID, $resultat->persona->id()->toString());
        self::assertSame([], $resultat->grups);
    }

    public function testObteTotesLesRelacionsDeLaPersona(): void
    {
        $personaId = PersonaUuid::fromString(self::UUID);

        $imatgeId = ImatgeId::fromString(
            '019b8f4a-7c2d-7a31-9b52-123456789abe',
        );

        $paisAutorId = PaisId::fromString(
            '019b8f4a-7c2d-7a31-9b52-123456789ab1',
        );

        $paisNaixementId = PaisId::fromString(
            '019b8f4a-7c2d-7a31-9b52-123456789ab2',
        );

        $paisDefuncioId = PaisId::fromString(
            '019b8f4a-7c2d-7a31-9b52-123456789ab3',
        );

        $ciutatNaixementId = CiutatId::fromString(
            '019b8f4a-7c2d-7a31-9b52-123456789ab4',
        );

        $ciutatDefuncioId = CiutatId::fromString(
            '019b8f4a-7c2d-7a31-9b52-123456789ab5',
        );

        $persona = $this->crearPersona(
            $personaId,
            self::SLUG,
            $paisAutorId,
            $ciutatNaixementId,
            $ciutatDefuncioId,
            $imatgeId,
        );

        $grupId = PersonaGrupId::fromString(
            '019b8f4a-7c2d-7a31-9b52-123456789ab6',
        );

        $grup = new PersonaGrup(
            id: $grupId,
            nom: 'Actors',
        );

        $createdAt = new \DateTimeImmutable('2026-01-01');
        $updatedAt = new \DateTimeImmutable('2026-01-02');

        $imatge = new Imatge(
            $imatgeId,
            'john-doe',
            'John Doe',
            'jpg',
            ImatgeTipus::Persona,
            null,
            1980,
            $createdAt,
            $updatedAt,
        );

        $paisAutor = new Pais(
            $paisAutorId,
            'País de l’autor',
            $createdAt,
            $updatedAt,
        );

        $paisNaixement = new Pais(
            $paisNaixementId,
            'País de naixement',
            $createdAt,
            $updatedAt,
        );

        $paisDefuncio = new Pais(
            $paisDefuncioId,
            'País de defunció',
            $createdAt,
            $updatedAt,
        );

        $ciutatNaixement = new Ciutat(
            $ciutatNaixementId,
            'Ciutat de naixement',
            'Descripció de la ciutat de naixement',
            $paisNaixementId,
            $createdAt,
            $updatedAt,
        );

        $ciutatDefuncio = new Ciutat(
            $ciutatDefuncioId,
            'Ciutat de defunció',
            'Descripció de la ciutat de defunció',
            $paisDefuncioId,
            $createdAt,
            $updatedAt,
        );

        $personaRepository = $this->createMock(PersonaRepository::class);
        $grupRepository = $this->createMock(PersonaGrupRepository::class);
        $imatgeRepository = $this->createMock(ImatgeRepository::class);
        $paisRepository = $this->createMock(PaisRepository::class);
        $ciutatRepository = $this->createMock(CiutatRepository::class);

        $personaRepository
            ->expects(self::once())
            ->method('findBySlug')
            ->with(self::SLUG)
            ->willReturn($persona);

        $grupRepository
            ->expects(self::once())
            ->method('findByPersonaId')
            ->with($personaId)
            ->willReturn([$grup]);

        $imatgeRepository
            ->expects(self::once())
            ->method('findById')
            ->with($imatgeId)
            ->willReturn($imatge);

        $paisRepository
            ->expects(self::exactly(3))
            ->method('findById')
            ->willReturnCallback(
                static function (PaisId $id) use (
                    $paisAutorId,
                    $paisNaixementId,
                    $paisDefuncioId,
                    $paisAutor,
                    $paisNaixement,
                    $paisDefuncio,
                ): ?Pais {
                    if ($id->toString() === $paisAutorId->toString()) {
                        return $paisAutor;
                    }

                    if ($id->toString() === $paisNaixementId->toString()) {
                        return $paisNaixement;
                    }

                    if ($id->toString() === $paisDefuncioId->toString()) {
                        return $paisDefuncio;
                    }

                    return null;
                },
            );

        $ciutatRepository
            ->expects(self::exactly(2))
            ->method('findById')
            ->willReturnCallback(
                static function (CiutatId $id) use (
                    $ciutatNaixementId,
                    $ciutatDefuncioId,
                    $ciutatNaixement,
                    $ciutatDefuncio,
                ): ?Ciutat {
                    if ($id->toString() === $ciutatNaixementId->toString()) {
                        return $ciutatNaixement;
                    }

                    if ($id->toString() === $ciutatDefuncioId->toString()) {
                        return $ciutatDefuncio;
                    }

                    return null;
                },
            );

        $useCase = new ObtenirPersonaUseCase(
            $personaRepository,
            $grupRepository,
            $imatgeRepository,
            $paisRepository,
            $ciutatRepository,
        );

        $resultat = $useCase->execute(self::SLUG);

        self::assertSame($persona, $resultat->persona);
        self::assertSame($imatge, $resultat->imatge);
        self::assertSame($paisAutor, $resultat->paisAutor);
        self::assertSame($ciutatNaixement, $resultat->ciutatNaixement);
        self::assertSame($paisNaixement, $resultat->paisNaixement);
        self::assertSame($ciutatDefuncio, $resultat->ciutatDefuncio);
        self::assertSame($paisDefuncio, $resultat->paisDefuncio);

        self::assertCount(1, $resultat->grups);
        self::assertSame($grup, $resultat->grups[0]);
        self::assertSame('Actors', $resultat->grups[0]->nom());
        self::assertSame(
            $grupId->toString(),
            $resultat->grups[0]->id()->toString(),
        );
    }

    public function testNoObteElPaisSiLaCiutatDeNaixementNoExisteix(): void
    {
        $ciutatNaixementId = CiutatId::fromString(
            '019b8f4a-7c2d-7a31-9b52-123456789ab4',
        );

        $persona = $this->crearPersona(
            PersonaUuid::fromString(self::UUID),
            self::SLUG,
            ciutatNaixementId: $ciutatNaixementId,
        );

        $personaRepository = $this->createMock(PersonaRepository::class);
        $grupRepository = $this->createMock(PersonaGrupRepository::class);
        $imatgeRepository = $this->createMock(ImatgeRepository::class);
        $paisRepository = $this->createMock(PaisRepository::class);
        $ciutatRepository = $this->createMock(CiutatRepository::class);

        $personaRepository
            ->expects(self::once())
            ->method('findBySlug')
            ->with(self::SLUG)
            ->willReturn($persona);

        $grupRepository
            ->expects(self::once())
            ->method('findByPersonaId')
            ->with($persona->id())
            ->willReturn([]);

        $imatgeRepository
            ->expects(self::once())
            ->method('findById')
            ->with($persona->imatgeId())
            ->willReturn(null);

        $ciutatRepository
            ->expects(self::once())
            ->method('findById')
            ->with($ciutatNaixementId)
            ->willReturn(null);

        $paisRepository
            ->expects(self::never())
            ->method('findById');

        $useCase = new ObtenirPersonaUseCase(
            $personaRepository,
            $grupRepository,
            $imatgeRepository,
            $paisRepository,
            $ciutatRepository,
        );

        $resultat = $useCase->execute(self::SLUG);

        self::assertNull($resultat->ciutatNaixement);
        self::assertNull($resultat->paisNaixement);
        self::assertNull($resultat->ciutatDefuncio);
        self::assertNull($resultat->paisDefuncio);
        self::assertNull($resultat->paisAutor);
        self::assertSame([], $resultat->grups);
    }

    private function crearPersona(
        PersonaUuid $id,
        string $slug = self::SLUG,
        ?PaisId $paisAutorId = null,
        ?CiutatId $ciutatNaixementId = null,
        ?CiutatId $ciutatDefuncioId = null,
        ?ImatgeId $imatgeId = null,
    ): Persona {
        return new Persona(
            id: $id,
            nom: 'John',
            cognoms: 'Doe',
            slug: $slug,
            sexe: Sexe::HOME,
            dataNaixement: new DataBiografica(15, 6, 1980),
            dataDefuncio: new DataBiografica(null, null, null),
            paisAutorId: $paisAutorId,
            imatgeId: $imatgeId ?? ImatgeId::fromString(
                '019b8f4a-7c2d-7a31-9b52-123456789abe',
            ),
            ciutatNaixementId: $ciutatNaixementId,
            ciutatDefuncioId: $ciutatDefuncioId,
            web: null,
            descripcio: null,
            createdAt: new \DateTimeImmutable('2026-01-01'),
            updatedAt: new \DateTimeImmutable('2026-01-02'),
        );
    }
}
