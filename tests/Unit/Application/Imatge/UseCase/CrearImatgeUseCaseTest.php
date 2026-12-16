<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Imatge\UseCase;

use App\Application\Imatge\Storage\ImatgeStorage;
use App\Application\Imatge\UseCase\CrearImatgeUseCase;
use App\Application\Shared\UuidGenerator;
use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\Repository\ImatgeRepository;
use PHPUnit\Framework\TestCase;

final class CrearImatgeUseCaseTest extends TestCase
{
    private const string SOURCE_PATH = '/tmp/foto-original.jpg';
    private const string NOM = 'Barcelona';
    private const string EXTENSION = 'jpg';
    private const string UUID_BINARY = "\x01\x02\x03\x04\x05\x06\x07\x08\x09\x10\x11\x12\x13\x14\x15\x16";

    public function testCreaImatgeCorrectament(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);
        $uuidGenerator = $this->createMock(UuidGenerator::class);

        $repository
            ->expects(self::once())
            ->method('existsByFitxerAndTipus')
            ->with('barcelona', ImatgeTipus::Persona)
            ->willReturn(false);

        $uuidGenerator
            ->expects(self::once())
            ->method('generateBinary')
            ->willReturn(self::UUID_BINARY);

        $storage
            ->expects(self::once())
            ->method('store')
            ->with(
                self::SOURCE_PATH,
                'barcelona',
                ImatgeTipus::Persona,
            )
            ->willReturn(self::EXTENSION);

        $repository
            ->expects(self::once())
            ->method('create')
            ->with(self::callback(
                static fn (Imatge $imatge): bool => self::NOM === $imatge->imatge()
                    && 'barcelona' === $imatge->fitxer()
                    && self::EXTENSION === $imatge->extension()
                    && ImatgeTipus::Persona === $imatge->tipus()
                    && self::UUID_BINARY === $imatge->id()->value(),
            ));

        $useCase = new CrearImatgeUseCase(
            $repository,
            $storage,
            $uuidGenerator,
        );

        $imatge = $useCase->execute(
            sourcePath: self::SOURCE_PATH,
            nom: self::NOM,
            tipus: ImatgeTipus::Persona,
        );

        self::assertInstanceOf(Imatge::class, $imatge);
        self::assertSame(self::NOM, $imatge->imatge());
        self::assertSame('barcelona', $imatge->fitxer());
        self::assertSame(self::EXTENSION, $imatge->extension());
        self::assertSame(ImatgeTipus::Persona, $imatge->tipus());
    }

    public function testGeneraFitxerSlugAmbAccents(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);
        $uuidGenerator = $this->createStub(UuidGenerator::class);

        $repository
            ->expects(self::once())
            ->method('existsByFitxerAndTipus')
            ->with(
                'crisi-economica-alemanya-1931',
                ImatgeTipus::HistoriaImatge,
            )
            ->willReturn(false);

        $uuidGenerator
            ->method('generateBinary')
            ->willReturn(self::UUID_BINARY);

        $storage
            ->expects(self::once())
            ->method('store')
            ->with(
                self::SOURCE_PATH,
                'crisi-economica-alemanya-1931',
                ImatgeTipus::HistoriaImatge,
            )
            ->willReturn(self::EXTENSION);

        $repository
            ->expects(self::once())
            ->method('create')
            ->with(self::callback(
                static fn (Imatge $imatge): bool => 'crisi-economica-alemanya-1931'
                    === $imatge->fitxer(),
            ));

        $useCase = new CrearImatgeUseCase(
            $repository,
            $storage,
            $uuidGenerator,
        );

        $imatge = $useCase->execute(
            sourcePath: self::SOURCE_PATH,
            nom: 'Crisi econòmica Alemanya 1931',
            tipus: ImatgeTipus::HistoriaImatge,
        );

        self::assertSame(
            'crisi-economica-alemanya-1931',
            $imatge->fitxer(),
        );
    }

    public function testGeneraSufixQuanElFitxerJaExisteix(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);
        $uuidGenerator = $this->createStub(UuidGenerator::class);

        $repository
            ->expects(self::exactly(3))
            ->method('existsByFitxerAndTipus')
            ->with(
                self::callback(
                    static fn (string $fitxer): bool => in_array(
                        $fitxer,
                        ['barcelona', 'barcelona-2', 'barcelona-3'],
                        true,
                    ),
                ),
                ImatgeTipus::Persona,
            )
            ->willReturnOnConsecutiveCalls(true, true, false);

        $uuidGenerator
            ->method('generateBinary')
            ->willReturn(self::UUID_BINARY);

        $storage
            ->expects(self::once())
            ->method('store')
            ->with(
                self::SOURCE_PATH,
                'barcelona-3',
                ImatgeTipus::Persona,
            )
            ->willReturn(self::EXTENSION);

        $repository
            ->expects(self::once())
            ->method('create')
            ->with(self::callback(
                static fn (Imatge $imatge): bool => 'barcelona-3'
                    === $imatge->fitxer(),
            ));

        $useCase = new CrearImatgeUseCase(
            $repository,
            $storage,
            $uuidGenerator,
        );

        $imatge = $useCase->execute(
            sourcePath: self::SOURCE_PATH,
            nom: self::NOM,
            tipus: ImatgeTipus::Persona,
        );

        self::assertSame('barcelona-3', $imatge->fitxer());
    }

    public function testPermetElMateixFitxerEnTipusDiferents(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);
        $uuidGenerator = $this->createStub(UuidGenerator::class);

        $repository
            ->expects(self::once())
            ->method('existsByFitxerAndTipus')
            ->with('barcelona', ImatgeTipus::HistoriaImatge)
            ->willReturn(false);

        $uuidGenerator
            ->method('generateBinary')
            ->willReturn(self::UUID_BINARY);

        $storage
            ->expects(self::once())
            ->method('store')
            ->with(
                self::SOURCE_PATH,
                'barcelona',
                ImatgeTipus::HistoriaImatge,
            )
            ->willReturn(self::EXTENSION);

        $repository
            ->expects(self::once())
            ->method('create');

        $useCase = new CrearImatgeUseCase(
            $repository,
            $storage,
            $uuidGenerator,
        );

        $imatge = $useCase->execute(
            sourcePath: self::SOURCE_PATH,
            nom: self::NOM,
            tipus: ImatgeTipus::HistoriaImatge,
        );

        self::assertSame('barcelona', $imatge->fitxer());
        self::assertSame(ImatgeTipus::HistoriaImatge, $imatge->tipus());
    }

    public function testRebutjaUnNomQueNoGeneraUnSlugValid(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);
        $uuidGenerator = $this->createMock(UuidGenerator::class);

        $repository
            ->expects(self::never())
            ->method('existsByFitxerAndTipus');

        $storage
            ->expects(self::never())
            ->method('store');

        $uuidGenerator
            ->expects(self::never())
            ->method('generateBinary');

        $useCase = new CrearImatgeUseCase(
            $repository,
            $storage,
            $uuidGenerator,
        );

        $this->expectException(\InvalidArgumentException::class);

        $useCase->execute(
            sourcePath: self::SOURCE_PATH,
            nom: '!!!',
            tipus: ImatgeTipus::Persona,
        );
    }

    public function testEliminaElFitxerSiLaConstruccioDeLaEntitatFalla(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);
        $uuidGenerator = $this->createStub(UuidGenerator::class);

        $repository
            ->expects(self::once())
            ->method('existsByFitxerAndTipus')
            ->with('barcelona', ImatgeTipus::Persona)
            ->willReturn(false);

        $uuidGenerator
            ->method('generateBinary')
            ->willReturn(self::UUID_BINARY);

        $storage
            ->expects(self::once())
            ->method('store')
            ->with(
                self::SOURCE_PATH,
                'barcelona',
                ImatgeTipus::Persona,
            )
            ->willReturn(self::EXTENSION);

        $storage
            ->expects(self::once())
            ->method('delete')
            ->with(
                'barcelona',
                ImatgeTipus::Persona,
                self::EXTENSION,
            );

        $repository
            ->expects(self::never())
            ->method('create');

        $useCase = new CrearImatgeUseCase(
            $repository,
            $storage,
            $uuidGenerator,
        );

        $this->expectException(\InvalidArgumentException::class);

        $useCase->execute(
            sourcePath: self::SOURCE_PATH,
            nom: self::NOM,
            tipus: ImatgeTipus::Persona,
            dataImatge: new \DateTimeImmutable('2026-01-15'),
            any: 2026,
        );
    }

    public function testEliminaElFitxerSiLaPersistenciaFalla(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);
        $uuidGenerator = $this->createStub(UuidGenerator::class);

        $repository
            ->expects(self::once())
            ->method('existsByFitxerAndTipus')
            ->with('barcelona', ImatgeTipus::Persona)
            ->willReturn(false);

        $uuidGenerator
            ->method('generateBinary')
            ->willReturn(self::UUID_BINARY);

        $storage
            ->expects(self::once())
            ->method('store')
            ->with(
                self::SOURCE_PATH,
                'barcelona',
                ImatgeTipus::Persona,
            )
            ->willReturn(self::EXTENSION);

        $storage
            ->expects(self::once())
            ->method('delete')
            ->with(
                'barcelona',
                ImatgeTipus::Persona,
                self::EXTENSION,
            );

        $originalException = new \RuntimeException('Error de persistència.');

        $repository
            ->expects(self::once())
            ->method('create')
            ->willThrowException($originalException);

        $useCase = new CrearImatgeUseCase(
            $repository,
            $storage,
            $uuidGenerator,
        );

        try {
            $useCase->execute(
                sourcePath: self::SOURCE_PATH,
                nom: self::NOM,
                tipus: ImatgeTipus::Persona,
            );

            self::fail('S’esperava una excepció de persistència.');
        } catch (\RuntimeException $exception) {
            self::assertSame($originalException, $exception);
        }
    }

    public function testInformaDelErrorSiTambeFallaLaNetejaDelFitxer(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);
        $uuidGenerator = $this->createStub(UuidGenerator::class);

        $repository
            ->expects(self::once())
            ->method('existsByFitxerAndTipus')
            ->with('barcelona', ImatgeTipus::Persona)
            ->willReturn(false);

        $uuidGenerator
            ->method('generateBinary')
            ->willReturn(self::UUID_BINARY);

        $storage
            ->expects(self::once())
            ->method('store')
            ->with(
                self::SOURCE_PATH,
                'barcelona',
                ImatgeTipus::Persona,
            )
            ->willReturn(self::EXTENSION);

        $originalException = new \RuntimeException('Error de persistència.');
        $cleanupException = new \RuntimeException('Error eliminant el fitxer.');

        $repository
            ->expects(self::once())
            ->method('create')
            ->willThrowException($originalException);

        $storage
            ->expects(self::once())
            ->method('delete')
            ->with(
                'barcelona',
                ImatgeTipus::Persona,
                self::EXTENSION,
            )
            ->willThrowException($cleanupException);

        $useCase = new CrearImatgeUseCase(
            $repository,
            $storage,
            $uuidGenerator,
        );

        try {
            $useCase->execute(
                sourcePath: self::SOURCE_PATH,
                nom: self::NOM,
                tipus: ImatgeTipus::Persona,
            );

            self::fail('S’esperava una excepció de compensació.');
        } catch (\RuntimeException $exception) {
            self::assertSame($originalException, $exception->getPrevious());
            self::assertStringContainsString(
                'Error eliminant el fitxer.',
                $exception->getMessage(),
            );
        }
    }

    public function testNoIntentaEliminarElFitxerSiFallaElEmmagatzematge(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);
        $uuidGenerator = $this->createStub(UuidGenerator::class);

        $repository
            ->expects(self::once())
            ->method('existsByFitxerAndTipus')
            ->with('barcelona', ImatgeTipus::Persona)
            ->willReturn(false);

        $uuidGenerator
            ->method('generateBinary')
            ->willReturn(self::UUID_BINARY);

        $storage
            ->expects(self::once())
            ->method('store')
            ->with(
                self::SOURCE_PATH,
                'barcelona',
                ImatgeTipus::Persona,
            )
            ->willThrowException(
                new \RuntimeException('Error emmagatzemant el fitxer.'),
            );

        $storage
            ->expects(self::never())
            ->method('delete');

        $repository
            ->expects(self::never())
            ->method('create');

        $useCase = new CrearImatgeUseCase(
            $repository,
            $storage,
            $uuidGenerator,
        );

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Error emmagatzemant el fitxer.');

        $useCase->execute(
            sourcePath: self::SOURCE_PATH,
            nom: self::NOM,
            tipus: ImatgeTipus::Persona,
        );
    }
}
