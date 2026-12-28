<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Persona\UseCase;

use App\Application\Persona\UseCase\EliminarPersonaUseCase;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Persona\Entity\Persona;
use App\Domain\Persona\Enum\Sexe;
use App\Domain\Persona\Repository\PersonaRepository;
use App\Domain\Persona\ValueObject\DataBiografica;
use App\Domain\Persona\ValueObject\PersonaUuid;
use App\Domain\Shared\Exception\NotFoundException;
use PHPUnit\Framework\TestCase;

final class EliminarPersonaUseCaseTest extends TestCase
{
    private const string UUID = '019b0000-0000-7000-8000-000000000001';

    private PersonaRepository $personaRepository;

    private EliminarPersonaUseCase $useCase;

    private Persona $persona;

    private PersonaUuid $personaId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->personaRepository = $this->createMock(PersonaRepository::class);

        $this->useCase = new EliminarPersonaUseCase(
            $this->personaRepository,
        );

        $this->personaId = PersonaUuid::fromString(self::UUID);

        $this->persona = new Persona(
            id: $this->personaId,
            nom: 'Persona',
            cognoms: 'De prova',
            slug: 'persona-de-prova',
            sexe: Sexe::HOME,
            dataNaixement: new DataBiografica(15, 6, 1980),
            dataDefuncio: new DataBiografica(null, null, null),
            paisAutorId: null,
            imatgeId: ImatgeId::fromString(
                '019b0000-0000-7000-8000-000000000002',
            ),
            ciutatNaixementId: null,
            ciutatDefuncioId: null,
            web: null,
            descripcio: null,
            createdAt: new \DateTimeImmutable('2026-01-01 10:00:00'),
            updatedAt: new \DateTimeImmutable('2026-01-01 10:00:00'),
        );
    }

    public function testEliminaCorrectamentUnaPersona(): void
    {
        $this->personaRepository
            ->expects(self::once())
            ->method('findById')
            ->with(self::callback(
                static fn (PersonaUuid $id): bool => self::UUID === $id->toString(),
            ))
            ->willReturn($this->persona);

        $this->personaRepository
            ->expects(self::once())
            ->method('delete')
            ->with(self::callback(
                static fn (PersonaUuid $id): bool => self::UUID === $id->toString(),
            ));

        $this->useCase->execute(self::UUID);
    }

    public function testLlanaExcepcioQuanLaPersonaNoExisteix(): void
    {
        $this->personaRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn(null);

        $this->personaRepository
            ->expects(self::never())
            ->method('delete');

        $this->expectException(NotFoundException::class);
        $this->expectExceptionMessage(
            'La persona indicada no existeix.',
        );

        $this->useCase->execute(self::UUID);
    }

    public function testNoEliminaUnaPersonaSiLaConsultaFalla(): void
    {
        $exception = new \RuntimeException(
            'Error en consultar la persona.',
        );

        $this->personaRepository
            ->expects(self::once())
            ->method('findById')
            ->willThrowException($exception);

        $this->personaRepository
            ->expects(self::never())
            ->method('delete');

        try {
            $this->useCase->execute(self::UUID);
            self::fail('S’esperava una excepció.');
        } catch (\RuntimeException $thrown) {
            self::assertSame($exception, $thrown);
        }
    }

    public function testPropagaLExcepcioSiFallaLEliminacio(): void
    {
        $this->personaRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($this->persona);

        $exception = new \RuntimeException(
            'Error en eliminar la persona.',
        );

        $this->personaRepository
            ->expects(self::once())
            ->method('delete')
            ->willThrowException($exception);

        try {
            $this->useCase->execute(self::UUID);
            self::fail('S’esperava una excepció.');
        } catch (\RuntimeException $thrown) {
            self::assertSame($exception, $thrown);
        }
    }

    public function testNoEliminaUnaPersonaAmbUuidDiferent(): void
    {
        $uuid = '019b0000-0000-7000-8000-000000000003';

        $persona = new Persona(
            id: PersonaUuid::fromString($uuid),
            nom: 'Una altra persona',
            cognoms: null,
            slug: null,
            sexe: Sexe::DONA,
            dataNaixement: new DataBiografica(null, null, null),
            dataDefuncio: new DataBiografica(null, null, null),
            paisAutorId: null,
            imatgeId: ImatgeId::fromString(
                '019b0000-0000-7000-8000-000000000002',
            ),
            ciutatNaixementId: null,
            ciutatDefuncioId: null,
            web: null,
            descripcio: null,
            createdAt: null,
            updatedAt: null,
        );

        $this->personaRepository
            ->expects(self::once())
            ->method('findById')
            ->with(self::callback(
                static fn (PersonaUuid $id): bool => self::UUID === $id->toString(),
            ))
            ->willReturn($persona);

        $this->personaRepository
            ->expects(self::once())
            ->method('delete')
            ->with(self::callback(
                static fn (PersonaUuid $id): bool => self::UUID === $id->toString(),
            ));

        $this->useCase->execute(self::UUID);
    }
}
