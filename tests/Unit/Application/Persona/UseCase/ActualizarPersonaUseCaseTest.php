<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Persona\UseCase;

use App\Application\Persona\Dto\ActualizarPersonaInput;
use App\Application\Persona\UseCase\ActualizarPersonaUseCase;
use App\Application\Shared\Exception\ValidationException;
use App\Application\Shared\TransactionManager;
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
use App\Domain\Persona\Enum\Sexe;
use App\Domain\Persona\Repository\PersonaGrupRepository;
use App\Domain\Persona\Repository\PersonaRepository;
use App\Domain\Persona\ValueObject\DataBiografica;
use App\Domain\Persona\ValueObject\PersonaUuid;
use App\Domain\Shared\Exception\NotFoundException;
use PHPUnit\Framework\TestCase;

final class ActualizarPersonaUseCaseTest extends TestCase
{
    private const string PERSONA_ID = '019710e4-90e4-735f-896a-f9d11d7106a5';
    private const string IMATGE_ID = '019710e4-90e4-735f-896a-f9d11d7106a1';
    private const string PAIS_ID = '019710e4-90e4-735f-896a-f9d11d7106a2';
    private const string CIUTAT_NAIXEMENT_ID = '019710e4-90e4-735f-896a-f9d11d7106a3';
    private const string CIUTAT_DEFUNCIO_ID = '019710e4-90e4-735f-896a-f9d11d7106a4';

    public function testActualitzaPersonaCorrectament(): void
    {
        $persona = $this->crearPersonaInicial();

        $personaRepository = $this->createMock(PersonaRepository::class);
        $paisRepository = $this->createMock(PaisRepository::class);
        $ciutatRepository = $this->createMock(CiutatRepository::class);
        $imatgeRepository = $this->createMock(ImatgeRepository::class);

        $personaRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($persona);

        $personaRepository
            ->expects(self::once())
            ->method('update')
            ->with(self::identicalTo($persona));

        $paisRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($this->crearPais());

        $ciutatRepository
            ->expects(self::exactly(2))
            ->method('findById')
            ->willReturnCallback(
                function (CiutatId $id): Ciutat {
                    if (self::CIUTAT_NAIXEMENT_ID === $id->toString()) {
                        return $this->crearCiutat(self::CIUTAT_NAIXEMENT_ID);
                    }

                    if (self::CIUTAT_DEFUNCIO_ID === $id->toString()) {
                        return $this->crearCiutat(self::CIUTAT_DEFUNCIO_ID);
                    }

                    throw new \LogicException('Identificador de ciudad inesperado.');
                },
            );

        $imatgeRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($this->crearImatge());

        $useCase = new ActualizarPersonaUseCase(
            $personaRepository,
            $this->crearPersonaGrupRepository(),
            $paisRepository,
            $ciutatRepository,
            $imatgeRepository,
            $this->crearTransactionManager(),
        );

        $input = new ActualizarPersonaInput(
            sexe: Sexe::DONA->value,
            imatgeId: self::IMATGE_ID,
            nom: '  Maria  ',
            cognoms: '  Exemple  ',
            slug: 'maria-exemple',
            diaNaixement: 15,
            mesNaixement: 6,
            anyNaixement: 1900,
            diaDefuncio: 20,
            mesDefuncio: 8,
            anyDefuncio: 1980,
            paisAutorId: self::PAIS_ID,
            ciutatNaixementId: self::CIUTAT_NAIXEMENT_ID,
            ciutatDefuncioId: self::CIUTAT_DEFUNCIO_ID,
            web: ' https://example.com ',
            descripcio: '  Biografia actualitzada  ',
        );

        $resultado = $useCase->execute(self::PERSONA_ID, $input);

        self::assertSame($persona, $resultado);

        self::assertSame('Maria', $resultado->nom());
        self::assertSame('Exemple', $resultado->cognoms());
        self::assertSame('maria-exemple', $resultado->slug());
        self::assertSame(Sexe::DONA, $resultado->sexe());

        self::assertSame(15, $resultado->dataNaixement()->dia());
        self::assertSame(6, $resultado->dataNaixement()->mes());
        self::assertSame(1900, $resultado->dataNaixement()->any());

        self::assertSame(20, $resultado->dataDefuncio()->dia());
        self::assertSame(8, $resultado->dataDefuncio()->mes());
        self::assertSame(1980, $resultado->dataDefuncio()->any());

        self::assertSame(self::PAIS_ID, $resultado->paisAutorId()?->toString());
        self::assertSame(self::IMATGE_ID, $resultado->imatgeId()->toString());

        self::assertSame(
            self::CIUTAT_NAIXEMENT_ID,
            $resultado->ciutatNaixementId()?->toString(),
        );

        self::assertSame(
            self::CIUTAT_DEFUNCIO_ID,
            $resultado->ciutatDefuncioId()?->toString(),
        );

        self::assertSame('https://example.com', $resultado->web());
        self::assertSame('Biografia actualitzada', $resultado->descripcio());
    }

    public function testPermetEliminarElsCampsOpcionales(): void
    {
        $persona = $this->crearPersonaInicial();

        $personaRepository = $this->createMock(PersonaRepository::class);
        $imatgeRepository = $this->createMock(ImatgeRepository::class);

        $paisRepository = $this->createStub(PaisRepository::class);
        $ciutatRepository = $this->createStub(CiutatRepository::class);

        $personaRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($persona);

        $personaRepository
            ->expects(self::once())
            ->method('update')
            ->with(self::identicalTo($persona));

        $imatgeRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($this->crearImatge());

        $input = new ActualizarPersonaInput(
            sexe: Sexe::HOME->value,
            imatgeId: self::IMATGE_ID,
        );

        $useCase = new ActualizarPersonaUseCase(
            $personaRepository,
            $this->crearPersonaGrupRepository(),
            $paisRepository,
            $ciutatRepository,
            $imatgeRepository,
            $this->crearTransactionManager(),
        );

        $resultado = $useCase->execute(self::PERSONA_ID, $input);

        self::assertNull($resultado->nom());
        self::assertNull($resultado->cognoms());
        self::assertNull($resultado->slug());
        self::assertNull($resultado->paisAutorId());
        self::assertNull($resultado->ciutatNaixementId());
        self::assertNull($resultado->ciutatDefuncioId());
        self::assertNull($resultado->web());
        self::assertNull($resultado->descripcio());

        self::assertNull($resultado->dataNaixement()->dia());
        self::assertNull($resultado->dataNaixement()->mes());
        self::assertNull($resultado->dataNaixement()->any());

        self::assertNull($resultado->dataDefuncio()->dia());
        self::assertNull($resultado->dataDefuncio()->mes());
        self::assertNull($resultado->dataDefuncio()->any());
    }

    public function testLlançaExcepcioSiLaPersonaNoExisteix(): void
    {
        $personaRepository = $this->createMock(PersonaRepository::class);
        $paisRepository = $this->createStub(PaisRepository::class);
        $ciutatRepository = $this->createStub(CiutatRepository::class);
        $imatgeRepository = $this->createStub(ImatgeRepository::class);

        $personaRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn(null);

        $personaRepository
            ->expects(self::never())
            ->method('update');

        $useCase = new ActualizarPersonaUseCase(
            $personaRepository,
            $this->crearPersonaGrupRepository(),
            $paisRepository,
            $ciutatRepository,
            $imatgeRepository,
            $this->crearTransactionManager(),
        );

        $this->expectException(NotFoundException::class);

        $useCase->execute(
            self::PERSONA_ID,
            $this->crearInputCompleto(),
        );
    }

    public function testLlançaExcepcioSiElPaisNoExisteix(): void
    {
        $personaRepository = $this->createMock(PersonaRepository::class);
        $paisRepository = $this->createMock(PaisRepository::class);
        $ciutatRepository = $this->createStub(CiutatRepository::class);
        $imatgeRepository = $this->createStub(ImatgeRepository::class);

        $personaRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($this->crearPersonaInicial());

        $personaRepository
            ->expects(self::never())
            ->method('update');

        $paisRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn(null);

        $useCase = new ActualizarPersonaUseCase(
            $personaRepository,
            $this->crearPersonaGrupRepository(),
            $paisRepository,
            $ciutatRepository,
            $imatgeRepository,
            $this->crearTransactionManager(),
        );

        $this->expectException(NotFoundException::class);

        $useCase->execute(
            self::PERSONA_ID,
            $this->crearInputCompleto(),
        );
    }

    public function testLlançaExcepcioSiLaCiutatDeNaixementNoExisteix(): void
    {
        $personaRepository = $this->createMock(PersonaRepository::class);
        $paisRepository = $this->createStub(PaisRepository::class);

        $paisRepository
            ->method('findById')
            ->willReturn($this->crearPais());

        $ciutatRepository = $this->createMock(CiutatRepository::class);
        $imatgeRepository = $this->createStub(ImatgeRepository::class);

        $personaRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($this->crearPersonaInicial());

        $personaRepository
            ->expects(self::never())
            ->method('update');

        $ciutatRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn(null);

        $useCase = new ActualizarPersonaUseCase(
            $personaRepository,
            $this->crearPersonaGrupRepository(),
            $paisRepository,
            $ciutatRepository,
            $imatgeRepository,
            $this->crearTransactionManager(),
        );

        $this->expectException(NotFoundException::class);

        $useCase->execute(
            self::PERSONA_ID,
            $this->crearInputCompleto(),
        );
    }

    public function testLlançaExcepcioSiLaCiutatDeDefuncioNoExisteix(): void
    {
        $personaRepository = $this->createMock(PersonaRepository::class);

        $paisRepository = $this->createStub(PaisRepository::class);

        $paisRepository
            ->method('findById')
            ->willReturn($this->crearPais());

        $ciutatRepository = $this->createMock(CiutatRepository::class);
        $imatgeRepository = $this->createStub(ImatgeRepository::class);

        $personaRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($this->crearPersonaInicial());

        $personaRepository
            ->expects(self::never())
            ->method('update');

        $ciutatRepository
            ->expects(self::exactly(2))
            ->method('findById')
            ->willReturnCallback(
                function (CiutatId $id): ?Ciutat {
                    if (self::CIUTAT_NAIXEMENT_ID === $id->toString()) {
                        return $this->crearCiutat(self::CIUTAT_NAIXEMENT_ID);
                    }

                    return null;
                },
            );

        $useCase = new ActualizarPersonaUseCase(
            $personaRepository,
            $this->crearPersonaGrupRepository(),
            $paisRepository,
            $ciutatRepository,
            $imatgeRepository,
            $this->crearTransactionManager(),
        );

        $this->expectException(NotFoundException::class);

        $useCase->execute(
            self::PERSONA_ID,
            $this->crearInputCompleto(),
        );
    }

    public function testLlançaExcepcioSiLaImatgeNoExisteix(): void
    {
        $personaRepository = $this->createMock(PersonaRepository::class);
        $paisRepository = $this->createStub(PaisRepository::class);

        $paisRepository
            ->method('findById')
            ->willReturn($this->crearPais());

        $ciutatRepository = $this->createStub(CiutatRepository::class);

        $ciutatRepository
            ->method('findById')
            ->willReturnCallback(
                fn (CiutatId $id): ?Ciutat => $this->crearCiutat($id->toString()),
            );

        $imatgeRepository = $this->createMock(ImatgeRepository::class);

        $personaRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($this->crearPersonaInicial());

        $personaRepository
            ->expects(self::never())
            ->method('update');

        $imatgeRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn(null);

        $useCase = new ActualizarPersonaUseCase(
            $personaRepository,
            $this->crearPersonaGrupRepository(),
            $paisRepository,
            $ciutatRepository,
            $imatgeRepository,
            $this->crearTransactionManager(),
        );

        $this->expectException(NotFoundException::class);

        $useCase->execute(
            self::PERSONA_ID,
            $this->crearInputCompleto(),
        );
    }

    public function testLlançaExcepcioSiElUuidDeLaPersonaNoEsValid(): void
    {
        $this->expectException(ValidationException::class);

        $useCase = new ActualizarPersonaUseCase(
            $this->createStub(PersonaRepository::class),
            $this->crearPersonaGrupRepository(),
            $this->createStub(PaisRepository::class),
            $this->createStub(CiutatRepository::class),
            $this->createStub(ImatgeRepository::class),
            $this->crearTransactionManager(),
        );

        $useCase->execute(
            'uuid-invalid',
            $this->crearInputCompleto(),
        );
    }

    public function testLlançaExcepcioSiElSexeNoEsValid(): void
    {
        $this->expectException(ValidationException::class);

        $useCase = new ActualizarPersonaUseCase(
            $this->createStub(PersonaRepository::class),
            $this->crearPersonaGrupRepository(),
            $this->createStub(PaisRepository::class),
            $this->createStub(CiutatRepository::class),
            $this->createStub(ImatgeRepository::class),
            $this->crearTransactionManager(),
        );

        $input = new ActualizarPersonaInput(
            sexe: 'invalid',
            imatgeId: self::IMATGE_ID,
        );

        $useCase->execute(self::PERSONA_ID, $input);
    }

    public function testLlançaExcepcioSiLaDataDeNaixementNoEsValida(): void
    {
        $this->expectException(ValidationException::class);

        $useCase = new ActualizarPersonaUseCase(
            $this->createStub(PersonaRepository::class),
            $this->crearPersonaGrupRepository(),
            $this->createStub(PaisRepository::class),
            $this->createStub(CiutatRepository::class),
            $this->createStub(ImatgeRepository::class),
            $this->crearTransactionManager(),
        );

        $input = new ActualizarPersonaInput(
            sexe: Sexe::HOME->value,
            imatgeId: self::IMATGE_ID,
            diaNaixement: 31,
            mesNaixement: 2,
            anyNaixement: 2025,
        );

        $useCase->execute(self::PERSONA_ID, $input);
    }

    private function crearPersonaGrupRepository(): PersonaGrupRepository
    {
        return $this->createStub(PersonaGrupRepository::class);
    }

    private function crearTransactionManager(): TransactionManager
    {
        return $this->createStub(TransactionManager::class);
    }

    private function crearPersonaInicial(): Persona
    {
        $ara = new \DateTimeImmutable('2026-01-01 10:00:00');

        return new Persona(
            PersonaUuid::fromString(self::PERSONA_ID),
            'Nom anterior',
            'Cognoms anteriors',
            'slug-anterior',
            Sexe::HOME,
            new DataBiografica(1, 1, 1950),
            new DataBiografica(1, 1, 2000),
            PaisId::fromString(self::PAIS_ID),
            ImatgeId::fromString(self::IMATGE_ID),
            CiutatId::fromString(self::CIUTAT_NAIXEMENT_ID),
            CiutatId::fromString(self::CIUTAT_DEFUNCIO_ID),
            'https://old.example.com',
            'Descripció anterior',
            $ara,
            $ara,
        );
    }

    private function crearInputCompleto(): ActualizarPersonaInput
    {
        return new ActualizarPersonaInput(
            sexe: Sexe::DONA->value,
            imatgeId: self::IMATGE_ID,
            diaNaixement: 15,
            mesNaixement: 6,
            anyNaixement: 1900,
            diaDefuncio: 20,
            mesDefuncio: 8,
            anyDefuncio: 1980,
            paisAutorId: self::PAIS_ID,
            ciutatNaixementId: self::CIUTAT_NAIXEMENT_ID,
            ciutatDefuncioId: self::CIUTAT_DEFUNCIO_ID,
        );
    }

    private function crearPais(): Pais
    {
        $ara = new \DateTimeImmutable('2026-01-01');

        return new Pais(
            PaisId::fromString(self::PAIS_ID),
            'País de prueba',
            $ara,
            $ara,
        );
    }

    private function crearCiutat(string $id): Ciutat
    {
        $ara = new \DateTimeImmutable('2026-01-01');

        return new Ciutat(
            CiutatId::fromString($id),
            'Ciudad de prueba',
            'Descripción',
            PaisId::fromString(self::PAIS_ID),
            $ara,
            $ara,
        );
    }

    private function crearImatge(): Imatge
    {
        $ara = new \DateTimeImmutable('2026-01-01');

        return new Imatge(
            ImatgeId::fromString(self::IMATGE_ID),
            'imatge-persona',
            'Imatge de prova',
            'jpg',
            ImatgeTipus::cases()[0],
            null,
            null,
            $ara,
        );
    }
}
