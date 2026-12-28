<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Persona\UseCase;

use App\Application\Persona\Dto\CrearPersonaInput;
use App\Application\Persona\UseCase\CrearPersonaUseCase;
use App\Application\Shared\Exception\ValidationException;
use App\Application\Shared\TransactionManager;
use App\Application\Shared\UuidGenerator;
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
use App\Domain\Persona\ValueObject\PersonaUuid;
use App\Domain\Shared\Exception\NotFoundException;
use PHPUnit\Framework\TestCase;

final class CrearPersonaUseCaseTest extends TestCase
{
    private const string IMATGE_UUID = '019710e4-90e4-735f-896a-f9d11d7106a1';
    private const string PAIS_UUID = '019710e4-90e4-735f-896a-f9d11d7106a2';
    private const string CIUTAT_NAIXEMENT_UUID = '019710e4-90e4-735f-896a-f9d11d7106a3';
    private const string CIUTAT_DEFUNCIO_UUID = '019710e4-90e4-735f-896a-f9d11d7106a4';

    private function crearInput(
        ?string $paisAutorId = null,
        ?string $ciutatNaixementId = null,
        ?string $ciutatDefuncioId = null,
    ): CrearPersonaInput {
        return new CrearPersonaInput(
            sexe: 'home',
            imatgeId: self::IMATGE_UUID,
            nom: ' Joan ',
            cognoms: ' Garcia ',
            slug: 'joan-garcia',
            diaNaixement: 15,
            mesNaixement: 6,
            anyNaixement: 1900,
            diaDefuncio: 20,
            mesDefuncio: 8,
            anyDefuncio: 1975,
            paisAutorId: $paisAutorId,
            ciutatNaixementId: $ciutatNaixementId,
            ciutatDefuncioId: $ciutatDefuncioId,
            web: ' https://example.com ',
            descripcio: ' Biografia de prova ',
        );
    }

    private function crearImatge(): Imatge
    {
        $ara = new \DateTimeImmutable('2026-01-01 10:00:00');

        return new Imatge(
            ImatgeId::fromString(self::IMATGE_UUID),
            'imatge-prova',
            'Imatge de prova',
            'jpg',
            ImatgeTipus::cases()[0],
            null,
            null,
            $ara,
        );
    }

    private function crearPais(): Pais
    {
        $ara = new \DateTimeImmutable('2026-01-01 10:00:00');

        return new Pais(
            PaisId::fromString(self::PAIS_UUID),
            'España',
            $ara,
            $ara,
        );
    }

    private function crearCiutat(string $uuid, PaisId $paisId): Ciutat
    {
        $ara = new \DateTimeImmutable('2026-01-01 10:00:00');

        return new Ciutat(
            CiutatId::fromString($uuid),
            'Barcelona',
            'Capital de Catalunya',
            $paisId,
            $ara,
            $ara,
        );
    }

    public function testCreaYPersisteixUnaPersonaCorrectament(): void
    {
        $uuidBinary = str_repeat("\x01", 16);

        $pais = $this->crearPais();
        $paisId = $pais->id();

        $ciutatNaixementId = CiutatId::fromString(
            self::CIUTAT_NAIXEMENT_UUID
        );

        $ciutatDefuncioId = CiutatId::fromString(
            self::CIUTAT_DEFUNCIO_UUID
        );

        $imatge = $this->crearImatge();

        $uuidGenerator = $this->createMock(UuidGenerator::class);

        $uuidGenerator
            ->expects($this->once())
            ->method('generateBinary')
            ->willReturn($uuidBinary);

        $paisRepository = $this->createMock(PaisRepository::class);

        $paisRepository
            ->expects($this->once())
            ->method('findById')
            ->with($paisId)
            ->willReturn($pais);

        $ciutatRepository = $this->createMock(CiutatRepository::class);

        $ciutatRepository
            ->expects($this->exactly(2))
            ->method('findById')
            ->willReturnCallback(
                function (CiutatId $id) use (
                    $ciutatNaixementId,
                    $ciutatDefuncioId,
                    $paisId,
                ): ?Ciutat {
                    if ($id->toString() === $ciutatNaixementId->toString()) {
                        return $this->crearCiutat(
                            self::CIUTAT_NAIXEMENT_UUID,
                            $paisId,
                        );
                    }

                    if ($id->toString() === $ciutatDefuncioId->toString()) {
                        return $this->crearCiutat(
                            self::CIUTAT_DEFUNCIO_UUID,
                            $paisId,
                        );
                    }

                    return null;
                }
            );

        $imatgeRepository = $this->createMock(ImatgeRepository::class);

        $imatgeRepository
            ->expects($this->once())
            ->method('findById')
            ->with($imatge->id())
            ->willReturn($imatge);

        $personaPersistida = null;

        $personaRepository = $this->createMock(PersonaRepository::class);

        $personaRepository
            ->expects($this->once())
            ->method('create')
            ->willReturnCallback(
                function (Persona $persona) use (&$personaPersistida): void {
                    $personaPersistida = $persona;
                }
            );

        $useCase = new CrearPersonaUseCase(
            $personaRepository,
            $this->crearPersonaGrupRepository(),
            $paisRepository,
            $ciutatRepository,
            $imatgeRepository,
            $uuidGenerator,
            $this->crearTransactionManager(),
        );

        $persona = $useCase->execute(
            $this->crearInput(
                self::PAIS_UUID,
                self::CIUTAT_NAIXEMENT_UUID,
                self::CIUTAT_DEFUNCIO_UUID,
            )
        );

        self::assertInstanceOf(Persona::class, $persona);
        self::assertInstanceOf(Persona::class, $personaPersistida);

        self::assertTrue(
            PersonaUuid::fromBytes($uuidBinary)->equals($persona->id())
        );

        self::assertSame('Joan', $persona->nom());
        self::assertSame('Garcia', $persona->cognoms());
        self::assertSame('joan-garcia', $persona->slug());
        self::assertSame(Sexe::HOME, $persona->sexe());

        self::assertSame(15, $persona->dataNaixement()->dia());
        self::assertSame(6, $persona->dataNaixement()->mes());
        self::assertSame(1900, $persona->dataNaixement()->any());

        self::assertSame(20, $persona->dataDefuncio()->dia());
        self::assertSame(8, $persona->dataDefuncio()->mes());
        self::assertSame(1975, $persona->dataDefuncio()->any());

        self::assertEquals($paisId, $persona->paisAutorId());
        self::assertEquals($imatge->id(), $persona->imatgeId());
        self::assertEquals($ciutatNaixementId, $persona->ciutatNaixementId());
        self::assertEquals($ciutatDefuncioId, $persona->ciutatDefuncioId());

        self::assertSame('https://example.com', $persona->web());
        self::assertSame('Biografia de prova', $persona->descripcio());

        self::assertNotNull($persona->createdAt());
        self::assertNotNull($persona->updatedAt());

        self::assertSame($persona, $personaPersistida);
    }

    public function testCreaUnaPersonaSenseReferenciesOpcionales(): void
    {
        $uuidBinary = str_repeat("\x02", 16);

        $imatge = $this->crearImatge();

        $uuidGenerator = $this->createMock(UuidGenerator::class);

        $uuidGenerator
            ->expects($this->once())
            ->method('generateBinary')
            ->willReturn($uuidBinary);

        $paisRepository = $this->createMock(PaisRepository::class);

        $paisRepository
            ->expects($this->never())
            ->method('findById');

        $ciutatRepository = $this->createMock(CiutatRepository::class);

        $ciutatRepository
            ->expects($this->never())
            ->method('findById');

        $imatgeRepository = $this->createMock(ImatgeRepository::class);

        $imatgeRepository
            ->expects($this->once())
            ->method('findById')
            ->with($imatge->id())
            ->willReturn($imatge);

        $personaRepository = $this->createMock(PersonaRepository::class);

        $personaRepository
            ->expects($this->once())
            ->method('create');

        $useCase = new CrearPersonaUseCase(
            $personaRepository,
            $this->crearPersonaGrupRepository(),
            $paisRepository,
            $ciutatRepository,
            $imatgeRepository,
            $uuidGenerator,
            $this->crearTransactionManager(),
        );

        $input = new CrearPersonaInput(
            sexe: 'dona',
            imatgeId: self::IMATGE_UUID,
        );

        $persona = $useCase->execute($input);

        self::assertNull($persona->nom());
        self::assertNull($persona->cognoms());
        self::assertNull($persona->slug());
        self::assertNull($persona->paisAutorId());
        self::assertNull($persona->ciutatNaixementId());
        self::assertNull($persona->ciutatDefuncioId());
        self::assertSame(Sexe::DONA, $persona->sexe());
    }

    public function testNoCreaUnaPersonaQuanElPaisNoExisteix(): void
    {
        $paisId = PaisId::fromString(self::PAIS_UUID);

        $uuidGenerator = $this->createMock(UuidGenerator::class);

        $uuidGenerator
            ->expects($this->never())
            ->method('generateBinary');

        $paisRepository = $this->createMock(PaisRepository::class);

        $paisRepository
            ->expects($this->once())
            ->method('findById')
            ->with($paisId)
            ->willReturn(null);

        $ciutatRepository = $this->createStub(CiutatRepository::class);
        $imatgeRepository = $this->createStub(ImatgeRepository::class);

        $personaRepository = $this->createMock(PersonaRepository::class);

        $personaRepository
            ->expects($this->never())
            ->method('create');

        $useCase = new CrearPersonaUseCase(
            $personaRepository,
            $this->crearPersonaGrupRepository(),
            $paisRepository,
            $ciutatRepository,
            $imatgeRepository,
            $uuidGenerator,
            $this->crearTransactionManager(),
        );

        $this->expectException(NotFoundException::class);

        $useCase->execute(
            $this->crearInput(self::PAIS_UUID)
        );
    }

    public function testNoCreaUnaPersonaQuanLaCiutatDeNaixementNoExisteix(): void
    {
        $ciutatId = CiutatId::fromString(
            self::CIUTAT_NAIXEMENT_UUID
        );

        $uuidGenerator = $this->createMock(UuidGenerator::class);

        $uuidGenerator
            ->expects($this->never())
            ->method('generateBinary');

        $paisRepository = $this->createStub(PaisRepository::class);

        $ciutatRepository = $this->createMock(CiutatRepository::class);

        $ciutatRepository
            ->expects($this->once())
            ->method('findById')
            ->with($ciutatId)
            ->willReturn(null);

        $imatgeRepository = $this->createStub(ImatgeRepository::class);
        $personaRepository = $this->createMock(PersonaRepository::class);

        $personaRepository
            ->expects($this->never())
            ->method('create');

        $useCase = new CrearPersonaUseCase(
            $personaRepository,
            $this->crearPersonaGrupRepository(),
            $paisRepository,
            $ciutatRepository,
            $imatgeRepository,
            $uuidGenerator,
            $this->crearTransactionManager(),
        );

        $this->expectException(NotFoundException::class);

        $useCase->execute(
            $this->crearInput(
                null,
                self::CIUTAT_NAIXEMENT_UUID,
            )
        );
    }

    public function testNoCreaUnaPersonaQuanLaCiutatDeDefuncioNoExisteix(): void
    {
        $ciutatId = CiutatId::fromString(
            self::CIUTAT_DEFUNCIO_UUID
        );

        $uuidGenerator = $this->createMock(UuidGenerator::class);

        $uuidGenerator
            ->expects($this->never())
            ->method('generateBinary');

        $paisRepository = $this->createStub(PaisRepository::class);

        $ciutatRepository = $this->createMock(CiutatRepository::class);

        $ciutatRepository
            ->expects($this->once())
            ->method('findById')
            ->with($ciutatId)
            ->willReturn(null);

        $imatgeRepository = $this->createStub(ImatgeRepository::class);
        $personaRepository = $this->createMock(PersonaRepository::class);

        $personaRepository
            ->expects($this->never())
            ->method('create');

        $useCase = new CrearPersonaUseCase(
            $personaRepository,
            $this->crearPersonaGrupRepository(),
            $paisRepository,
            $ciutatRepository,
            $imatgeRepository,
            $uuidGenerator,
            $this->crearTransactionManager(),
        );

        $this->expectException(NotFoundException::class);

        $useCase->execute(
            $this->crearInput(
                null,
                null,
                self::CIUTAT_DEFUNCIO_UUID,
            )
        );
    }

    public function testNoCreaUnaPersonaQuanLaImatgeNoExisteix(): void
    {
        $imatgeId = ImatgeId::fromString(self::IMATGE_UUID);

        $uuidGenerator = $this->createMock(UuidGenerator::class);

        $uuidGenerator
            ->expects($this->never())
            ->method('generateBinary');

        $paisRepository = $this->createStub(PaisRepository::class);
        $ciutatRepository = $this->createStub(CiutatRepository::class);

        $imatgeRepository = $this->createMock(ImatgeRepository::class);

        $imatgeRepository
            ->expects($this->once())
            ->method('findById')
            ->with($imatgeId)
            ->willReturn(null);

        $personaRepository = $this->createMock(PersonaRepository::class);

        $personaRepository
            ->expects($this->never())
            ->method('create');

        $useCase = new CrearPersonaUseCase(
            $personaRepository,
            $this->crearPersonaGrupRepository(),
            $paisRepository,
            $ciutatRepository,
            $imatgeRepository,
            $uuidGenerator,
            $this->crearTransactionManager(),
        );

        $this->expectException(NotFoundException::class);

        $useCase->execute($this->crearInput());
    }

    public function testRebutjaUnSexeNoValid(): void
    {
        $uuidGenerator = $this->createMock(UuidGenerator::class);

        $uuidGenerator
            ->expects($this->never())
            ->method('generateBinary');

        $personaRepository = $this->createMock(PersonaRepository::class);

        $personaRepository
            ->expects($this->never())
            ->method('create');

        $useCase = new CrearPersonaUseCase(
            $personaRepository,
            $this->crearPersonaGrupRepository(),
            $this->createStub(PaisRepository::class),
            $this->createStub(CiutatRepository::class),
            $this->createStub(ImatgeRepository::class),
            $uuidGenerator,
            $this->crearTransactionManager(),
        );

        $input = new CrearPersonaInput(
            sexe: 'altre',
            imatgeId: self::IMATGE_UUID,
        );

        $this->expectException(ValidationException::class);

        $useCase->execute($input);
    }

    public function testRebutjaUnaDataDeNaixementNoValida(): void
    {
        $uuidGenerator = $this->createMock(UuidGenerator::class);

        $uuidGenerator
            ->expects($this->never())
            ->method('generateBinary');

        $personaRepository = $this->createMock(PersonaRepository::class);

        $personaRepository
            ->expects($this->never())
            ->method('create');

        $useCase = new CrearPersonaUseCase(
            $personaRepository,
            $this->crearPersonaGrupRepository(),
            $this->createStub(PaisRepository::class),
            $this->createStub(CiutatRepository::class),
            $this->createStub(ImatgeRepository::class),
            $uuidGenerator,
            $this->crearTransactionManager(),
        );

        $input = new CrearPersonaInput(
            sexe: 'home',
            imatgeId: self::IMATGE_UUID,
            diaNaixement: 31,
            mesNaixement: 2,
            anyNaixement: 1900,
        );

        $this->expectException(ValidationException::class);

        $useCase->execute($input);
    }

    public function testRebutjaUnIdentificadorDImatgeNoValid(): void
    {
        $uuidGenerator = $this->createMock(UuidGenerator::class);

        $uuidGenerator
            ->expects($this->never())
            ->method('generateBinary');

        $personaRepository = $this->createMock(PersonaRepository::class);

        $personaRepository
            ->expects($this->never())
            ->method('create');

        $useCase = new CrearPersonaUseCase(
            $personaRepository,
            $this->crearPersonaGrupRepository(),
            $this->createStub(PaisRepository::class),
            $this->createStub(CiutatRepository::class),
            $this->createStub(ImatgeRepository::class),
            $uuidGenerator,
            $this->crearTransactionManager(),
        );

        $input = new CrearPersonaInput(
            sexe: 'home',
            imatgeId: 'identificador-invalid',
        );

        $this->expectException(ValidationException::class);

        $useCase->execute($input);
    }

    private function crearPersonaGrupRepository(): PersonaGrupRepository
    {
        $repository = $this->createStub(PersonaGrupRepository::class);

        $repository
            ->method('existsAll')
            ->willReturn(true);

        return $repository;
    }

    private function crearTransactionManager(): TransactionManager
    {
        return $this->createStub(TransactionManager::class);
    }
}
