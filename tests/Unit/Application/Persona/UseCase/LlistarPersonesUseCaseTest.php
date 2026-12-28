<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Persona\UseCase;

use App\Application\Persona\UseCase\LlistarPersonesUseCase;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Persona\Entity\Persona;
use App\Domain\Persona\Enum\Sexe;
use App\Domain\Persona\Repository\PersonaGrupRepository;
use App\Domain\Persona\Repository\PersonaRepository;
use App\Domain\Persona\ValueObject\DataBiografica;
use App\Domain\Persona\ValueObject\PersonaUuid;
use PHPUnit\Framework\TestCase;

final class LlistarPersonesUseCaseTest extends TestCase
{
    private const string PERSONA_ID = '019710e4-90e4-735f-896a-f9d11d7106a5';

    public function testLlistaPersonesAmbPaginacioPerDefecte(): void
    {
        $persona = $this->crearPersona();

        $repository = $this->createMock(PersonaRepository::class);
        $grupRepository = $this->createMock(PersonaGrupRepository::class);

        $repository
            ->expects(self::once())
            ->method('countAll')
            ->willReturn(45);

        $repository
            ->expects(self::once())
            ->method('findAllPaginated')
            ->with(20, 0)
            ->willReturn([$persona]);

        $grupRepository
            ->expects(self::once())
            ->method('findByPersonaIds')
            ->with([$persona->id()])
            ->willReturn([]);

        $useCase = new LlistarPersonesUseCase(
            $repository,
            $grupRepository,
        );

        $resultat = $useCase->execute();

        self::assertCount(1, $resultat['persones']);
        self::assertSame($persona, $resultat['persones'][0]);
        self::assertSame([], $resultat['grups']);
        self::assertSame(1, $resultat['page']);
        self::assertSame(20, $resultat['limit']);
        self::assertSame(45, $resultat['total']);
        self::assertSame(3, $resultat['total_pages']);
    }

    public function testLlistaPersonesAmbPaginacioPersonalitzada(): void
    {
        $persona = $this->crearPersona();

        $repository = $this->createMock(PersonaRepository::class);
        $grupRepository = $this->createMock(PersonaGrupRepository::class);

        $repository
            ->expects(self::once())
            ->method('countAll')
            ->willReturn(50);

        $repository
            ->expects(self::once())
            ->method('findAllPaginated')
            ->with(10, 20)
            ->willReturn([$persona]);

        $grupRepository
            ->expects(self::once())
            ->method('findByPersonaIds')
            ->with([$persona->id()])
            ->willReturn([]);

        $useCase = new LlistarPersonesUseCase(
            $repository,
            $grupRepository,
        );

        $resultat = $useCase->execute(3, 10);

        self::assertCount(1, $resultat['persones']);
        self::assertSame($persona, $resultat['persones'][0]);
        self::assertSame([], $resultat['grups']);
        self::assertSame(3, $resultat['page']);
        self::assertSame(10, $resultat['limit']);
        self::assertSame(50, $resultat['total']);
        self::assertSame(5, $resultat['total_pages']);
    }

    public function testRetornaLlistaBuidaQuanNoHiHaPersones(): void
    {
        $repository = $this->createMock(PersonaRepository::class);
        $grupRepository = $this->createMock(PersonaGrupRepository::class);

        $repository
            ->expects(self::once())
            ->method('countAll')
            ->willReturn(0);

        $repository
            ->expects(self::once())
            ->method('findAllPaginated')
            ->with(20, 0)
            ->willReturn([]);

        $grupRepository
            ->expects(self::never())
            ->method('findByPersonaIds');

        $useCase = new LlistarPersonesUseCase(
            $repository,
            $grupRepository,
        );

        $resultat = $useCase->execute();

        self::assertSame([], $resultat['persones']);
        self::assertSame([], $resultat['grups']);
        self::assertSame(1, $resultat['page']);
        self::assertSame(20, $resultat['limit']);
        self::assertSame(0, $resultat['total']);
        self::assertSame(0, $resultat['total_pages']);
    }

    public function testLlanaExcepcioSiLaPaginaEsInferiorAU(): void
    {
        $repository = $this->createMock(PersonaRepository::class);
        $grupRepository = $this->createMock(PersonaGrupRepository::class);

        $repository
            ->expects(self::never())
            ->method('countAll');

        $repository
            ->expects(self::never())
            ->method('findAllPaginated');

        $grupRepository
            ->expects(self::never())
            ->method('findByPersonaIds');

        $useCase = new LlistarPersonesUseCase(
            $repository,
            $grupRepository,
        );

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'El número de página ha de ser superior a cero.',
        );

        $useCase->execute(0);
    }

    public function testLlanaExcepcioSiElLimitEsInferiorAU(): void
    {
        $repository = $this->createMock(PersonaRepository::class);
        $grupRepository = $this->createMock(PersonaGrupRepository::class);

        $repository
            ->expects(self::never())
            ->method('countAll');

        $repository
            ->expects(self::never())
            ->method('findAllPaginated');

        $grupRepository
            ->expects(self::never())
            ->method('findByPersonaIds');

        $useCase = new LlistarPersonesUseCase(
            $repository,
            $grupRepository,
        );

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'El límite de personas debe estar entre 1 y 100.',
        );

        $useCase->execute(1, 0);
    }

    public function testLlanaExcepcioSiElLimitSuperaElMaximPermes(): void
    {
        $repository = $this->createMock(PersonaRepository::class);
        $grupRepository = $this->createMock(PersonaGrupRepository::class);

        $repository
            ->expects(self::never())
            ->method('countAll');

        $repository
            ->expects(self::never())
            ->method('findAllPaginated');

        $grupRepository
            ->expects(self::never())
            ->method('findByPersonaIds');

        $useCase = new LlistarPersonesUseCase(
            $repository,
            $grupRepository,
        );

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'El límite de personas debe estar entre 1 y 100.',
        );

        $useCase->execute(1, 101);
    }

    private function crearPersona(): Persona
    {
        $ara = new \DateTimeImmutable('2026-01-01 10:00:00');

        return new Persona(
            id: PersonaUuid::fromString(self::PERSONA_ID),
            nom: 'Maria',
            cognoms: 'Exemple',
            slug: 'maria-exemple',
            sexe: Sexe::DONA,
            dataNaixement: new DataBiografica(15, 6, 1900),
            dataDefuncio: new DataBiografica(null, null, null),
            paisAutorId: null,
            imatgeId: ImatgeId::fromString(
                '019710e4-90e4-735f-896a-f9d11d7106a1',
            ),
            ciutatNaixementId: null,
            ciutatDefuncioId: null,
            web: null,
            descripcio: null,
            createdAt: $ara,
            updatedAt: $ara,
        );
    }
}
