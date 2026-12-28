<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Persona\UseCase;

use App\Application\Persona\UseCase\ObtenirPersonaUseCase;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Persona\Entity\Persona;
use App\Domain\Persona\Enum\Sexe;
use App\Domain\Persona\Repository\PersonaRepository;
use App\Domain\Persona\ValueObject\DataBiografica;
use App\Domain\Persona\ValueObject\PersonaUuid;
use App\Domain\Shared\Exception\NotFoundException;
use PHPUnit\Framework\TestCase;

final class ObtenirPersonaUseCaseTest extends TestCase
{
    private const string UUID = '019b8f4a-7c2d-7a31-9b52-123456789abc';

    public function testObtePersonaCorrectament(): void
    {
        $personaId = PersonaUuid::fromString(self::UUID);
        $persona = $this->crearPersona($personaId);

        $repository = $this->createMock(PersonaRepository::class);

        $repository
            ->expects(self::once())
            ->method('findById')
            ->with(self::callback(
                static fn (PersonaUuid $id): bool => self::UUID === $id->toString(),
            ))
            ->willReturn($persona);

        $useCase = new ObtenirPersonaUseCase($repository);

        $resultat = $useCase->execute(self::UUID);

        self::assertSame($persona, $resultat);
        self::assertSame(self::UUID, $resultat->id()->toString());
        self::assertSame('John', $resultat->nom());
        self::assertSame('Doe', $resultat->cognoms());
        self::assertSame(Sexe::HOME, $resultat->sexe());
    }

    public function testLlanaExcepcioSiLaPersonaNoExisteix(): void
    {
        $repository = $this->createMock(PersonaRepository::class);

        $repository
            ->expects(self::once())
            ->method('findById')
            ->with(self::callback(
                static fn (PersonaUuid $id): bool => self::UUID === $id->toString(),
            ))
            ->willReturn(null);

        $useCase = new ObtenirPersonaUseCase($repository);

        $this->expectException(NotFoundException::class);
        $this->expectExceptionMessage('La persona indicada no existeix.');

        $useCase->execute(self::UUID);
    }

    public function testRetornaLaPersonaIdentificadaPelUuidRebut(): void
    {
        $uuid = '019b8f4a-7c2d-7a31-9b52-123456789abd';
        $persona = $this->crearPersona(PersonaUuid::fromString($uuid));

        $repository = $this->createMock(PersonaRepository::class);

        $repository
            ->expects(self::once())
            ->method('findById')
            ->with(self::callback(
                static fn (PersonaUuid $id): bool => $uuid === $id->toString(),
            ))
            ->willReturn($persona);

        $useCase = new ObtenirPersonaUseCase($repository);

        $resultat = $useCase->execute($uuid);

        self::assertSame($uuid, $resultat->id()->toString());
    }

    private function crearPersona(PersonaUuid $id): Persona
    {
        return new Persona(
            id: $id,
            nom: 'John',
            cognoms: 'Doe',
            slug: 'john-doe',
            sexe: Sexe::HOME,
            dataNaixement: new DataBiografica(15, 6, 1980),
            dataDefuncio: new DataBiografica(null, null, null),
            paisAutorId: null,
            imatgeId: ImatgeId::fromString(
                '019b8f4a-7c2d-7a31-9b52-123456789abe',
            ),
            ciutatNaixementId: null,
            ciutatDefuncioId: null,
            web: null,
            descripcio: null,
            createdAt: new \DateTimeImmutable('2026-01-01'),
            updatedAt: new \DateTimeImmutable('2026-01-02'),
        );
    }
}
