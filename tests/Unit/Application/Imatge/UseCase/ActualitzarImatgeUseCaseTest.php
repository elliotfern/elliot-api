<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Imatge\UseCase;

use App\Application\Imatge\Storage\ImatgeStorage;
use App\Application\Imatge\UseCase\ActualitzarImatgeUseCase;
use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\Repository\ImatgeRepository;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Shared\Exception\NotFoundException;
use PHPUnit\Framework\TestCase;

final class ActualitzarImatgeUseCaseTest extends TestCase
{
    private const string ID = '019b2f3a-7c4d-7abc-8def-0123456789ab';
    private const string FITXER = 'barcelona';
    private const string SOURCE_PATH = '/tmp/foto-nova.png';
    private const string NOM = 'Barcelona actualitzada';
    private const string EXTENSION_ORIGINAL = 'jpg';
    private const string EXTENSION_NOVA = 'png';

    public function testActualitzaImatgeCorrectament(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);

        $imatge = $this->crearImatge();
        $novaDataImatge = new \DateTimeImmutable('2026-06-15');

        $repository
            ->expects(self::once())
            ->method('findById')
            ->with(self::callback(
                static fn (ImatgeId $id): bool => self::ID === $id->toString(),
            ))
            ->willReturn($imatge);

        $storage
            ->expects(self::once())
            ->method('replace')
            ->with(
                self::SOURCE_PATH,
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION_ORIGINAL,
                ImatgeTipus::Blog,
            )
            ->willReturn(self::EXTENSION_NOVA);

        $repository
            ->expects(self::once())
            ->method('update')
            ->with(self::callback(
                static fn (Imatge $imatgeActualitzada): bool => self::NOM === $imatgeActualitzada->imatge()
                    && self::FITXER === $imatgeActualitzada->fitxer()
                    && ImatgeTipus::Blog === $imatgeActualitzada->tipus()
                    && self::EXTENSION_NOVA === $imatgeActualitzada->extension()
                    && $novaDataImatge == $imatgeActualitzada->dataImatge()
                    && null === $imatgeActualitzada->any()
                    && self::ID === $imatgeActualitzada->id()->toString(),
            ));

        $storage
            ->expects(self::once())
            ->method('commitReplacement')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION_ORIGINAL,
            );

        $storage
            ->expects(self::never())
            ->method('rollbackReplacement');

        $useCase = new ActualitzarImatgeUseCase($repository, $storage);

        $resultat = $useCase->execute(
            id: self::ID,
            sourcePath: self::SOURCE_PATH,
            nom: self::NOM,
            tipus: ImatgeTipus::Blog,
            dataImatge: $novaDataImatge,
        );

        self::assertSame($imatge, $resultat);
        self::assertSame(self::NOM, $resultat->imatge());
        self::assertSame(self::FITXER, $resultat->fitxer());
        self::assertSame(ImatgeTipus::Blog, $resultat->tipus());
        self::assertSame(self::EXTENSION_NOVA, $resultat->extension());
        self::assertSame($novaDataImatge, $resultat->dataImatge());
        self::assertSame(self::ID, $resultat->id()->toString());
    }

    public function testLlançaExcepcioSiLaImatgeNoExisteix(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);

        $repository
            ->expects(self::once())
            ->method('findById')
            ->willReturn(null);

        $storage
            ->expects(self::never())
            ->method('replace');

        $storage
            ->expects(self::never())
            ->method('commitReplacement');

        $storage
            ->expects(self::never())
            ->method('rollbackReplacement');

        $repository
            ->expects(self::never())
            ->method('update');

        $useCase = new ActualitzarImatgeUseCase($repository, $storage);

        $this->expectException(NotFoundException::class);
        $this->expectExceptionMessage('La imatge indicada no existeix.');

        $useCase->execute(
            id: self::ID,
            sourcePath: self::SOURCE_PATH,
            nom: self::NOM,
            tipus: ImatgeTipus::Blog,
        );
    }

    public function testNoActualitzaLaImatgeSiFallaLaSubstitucioDelFitxer(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);

        $imatge = $this->crearImatge();

        $repository
            ->method('findById')
            ->willReturn($imatge);

        $originalException = new \RuntimeException(
            'Error substituint el fitxer.',
        );

        $storage
            ->expects(self::once())
            ->method('replace')
            ->with(
                self::SOURCE_PATH,
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION_ORIGINAL,
                ImatgeTipus::Blog,
            )
            ->willThrowException($originalException);

        $storage
            ->expects(self::never())
            ->method('rollbackReplacement');

        $storage
            ->expects(self::never())
            ->method('commitReplacement');

        $repository
            ->expects(self::never())
            ->method('update');

        $useCase = new ActualitzarImatgeUseCase($repository, $storage);

        try {
            $useCase->execute(
                id: self::ID,
                sourcePath: self::SOURCE_PATH,
                nom: self::NOM,
                tipus: ImatgeTipus::Blog,
            );

            self::fail('S’esperava una excepció de substitució.');
        } catch (\RuntimeException $exception) {
            self::assertSame($originalException, $exception);
        }
    }

    public function testRecuperaElFitxerOriginalSiFallaLaValidacioDeLEntitat(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);

        $imatge = $this->crearImatge();

        $repository
            ->method('findById')
            ->willReturn($imatge);

        $storage
            ->expects(self::once())
            ->method('replace')
            ->with(
                self::SOURCE_PATH,
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION_ORIGINAL,
                ImatgeTipus::Blog,
            )
            ->willReturn(self::EXTENSION_NOVA);

        $storage
            ->expects(self::once())
            ->method('rollbackReplacement')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION_ORIGINAL,
                ImatgeTipus::Blog,
                self::EXTENSION_NOVA,
            );

        $storage
            ->expects(self::never())
            ->method('commitReplacement');

        $repository
            ->expects(self::never())
            ->method('update');

        $useCase = new ActualitzarImatgeUseCase($repository, $storage);

        $this->expectException(\InvalidArgumentException::class);

        $useCase->execute(
            id: self::ID,
            sourcePath: self::SOURCE_PATH,
            nom: '',
            tipus: ImatgeTipus::Blog,
        );
    }

    public function testRecuperaElFitxerOriginalSiFallaLaPersistencia(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);

        $imatge = $this->crearImatge();

        $repository
            ->method('findById')
            ->willReturn($imatge);

        $storage
            ->expects(self::once())
            ->method('replace')
            ->with(
                self::SOURCE_PATH,
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION_ORIGINAL,
                ImatgeTipus::Blog,
            )
            ->willReturn(self::EXTENSION_NOVA);

        $originalException = new \RuntimeException(
            'Error de persistència.',
        );

        $repository
            ->expects(self::once())
            ->method('update')
            ->willThrowException($originalException);

        $storage
            ->expects(self::once())
            ->method('rollbackReplacement')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION_ORIGINAL,
                ImatgeTipus::Blog,
                self::EXTENSION_NOVA,
            );

        $storage
            ->expects(self::never())
            ->method('commitReplacement');

        $useCase = new ActualitzarImatgeUseCase($repository, $storage);

        try {
            $useCase->execute(
                id: self::ID,
                sourcePath: self::SOURCE_PATH,
                nom: self::NOM,
                tipus: ImatgeTipus::Blog,
            );

            self::fail('S’esperava una excepció de persistència.');
        } catch (\RuntimeException $exception) {
            self::assertSame($originalException, $exception);
        }
    }

    public function testInformaDelErrorSiTambeFallaElRollback(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);

        $imatge = $this->crearImatge();

        $repository
            ->method('findById')
            ->willReturn($imatge);

        $storage
            ->expects(self::once())
            ->method('replace')
            ->with(
                self::SOURCE_PATH,
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION_ORIGINAL,
                ImatgeTipus::Blog,
            )
            ->willReturn(self::EXTENSION_NOVA);

        $originalException = new \RuntimeException(
            'Error de persistència.',
        );

        $rollbackException = new \RuntimeException(
            'Error restaurant el fitxer original.',
        );

        $repository
            ->expects(self::once())
            ->method('update')
            ->willThrowException($originalException);

        $storage
            ->expects(self::once())
            ->method('rollbackReplacement')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION_ORIGINAL,
                ImatgeTipus::Blog,
                self::EXTENSION_NOVA,
            )
            ->willThrowException($rollbackException);

        $storage
            ->expects(self::never())
            ->method('commitReplacement');

        $useCase = new ActualitzarImatgeUseCase($repository, $storage);

        try {
            $useCase->execute(
                id: self::ID,
                sourcePath: self::SOURCE_PATH,
                nom: self::NOM,
                tipus: ImatgeTipus::Blog,
            );

            self::fail('S’esperava una excepció de compensació.');
        } catch (\RuntimeException $exception) {
            self::assertSame($originalException, $exception->getPrevious());

            self::assertStringContainsString(
                'Error de persistència.',
                $exception->getMessage(),
            );

            self::assertStringContainsString(
                'Error restaurant el fitxer original.',
                $exception->getMessage(),
            );
        }
    }

    public function testInformaSiNoPotEliminarElRespatllerDespresDePersistir(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);

        $imatge = $this->crearImatge();

        $repository
            ->method('findById')
            ->willReturn($imatge);

        $storage
            ->expects(self::once())
            ->method('replace')
            ->with(
                self::SOURCE_PATH,
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION_ORIGINAL,
                ImatgeTipus::Blog,
            )
            ->willReturn(self::EXTENSION_NOVA);

        $repository
            ->expects(self::once())
            ->method('update');

        $commitException = new \RuntimeException(
            'Error eliminant el respatller.',
        );

        $storage
            ->expects(self::once())
            ->method('commitReplacement')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION_ORIGINAL,
            )
            ->willThrowException($commitException);

        $storage
            ->expects(self::never())
            ->method('rollbackReplacement');

        $useCase = new ActualitzarImatgeUseCase($repository, $storage);

        try {
            $useCase->execute(
                id: self::ID,
                sourcePath: self::SOURCE_PATH,
                nom: self::NOM,
                tipus: ImatgeTipus::Blog,
            );

            self::fail('S’esperava una excepció en eliminar el respatller.');
        } catch (\RuntimeException $exception) {
            self::assertSame($commitException, $exception->getPrevious());

            self::assertSame(
                'La imatge s’ha actualitzat correctament a la base de dades, però no s’ha pogut eliminar el fitxer de respatller.',
                $exception->getMessage(),
            );
        }
    }

    public function testCanviaElTipusMoventElFitxerCorrectament(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);

        $imatge = $this->crearImatge();

        $repository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($imatge);

        $storage
            ->expects(self::once())
            ->method('move')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                ImatgeTipus::Blog,
                self::EXTENSION_ORIGINAL,
            );

        $repository
            ->expects(self::once())
            ->method('update')
            ->with(self::callback(
                static fn (Imatge $imatgeActualitzada): bool => self::NOM === $imatgeActualitzada->imatge()
                    && self::FITXER === $imatgeActualitzada->fitxer()
                    && ImatgeTipus::Blog === $imatgeActualitzada->tipus()
                    && self::EXTENSION_ORIGINAL === $imatgeActualitzada->extension()
                    && self::ID === $imatgeActualitzada->id()->toString(),
            ));

        $storage
            ->expects(self::once())
            ->method('commitMove')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION_ORIGINAL,
            );

        $storage
            ->expects(self::never())
            ->method('rollbackMove');

        $storage
            ->expects(self::never())
            ->method('replace');

        $useCase = new ActualitzarImatgeUseCase($repository, $storage);

        $resultat = $useCase->execute(
            id: self::ID,
            sourcePath: null,
            nom: self::NOM,
            tipus: ImatgeTipus::Blog,
        );

        self::assertSame($imatge, $resultat);
        self::assertSame(self::FITXER, $resultat->fitxer());
        self::assertSame(ImatgeTipus::Blog, $resultat->tipus());
        self::assertSame(self::EXTENSION_ORIGINAL, $resultat->extension());
    }

    public function testRestauraElFitxerOriginalSiFallaLaPersistenciaDespresDelMoviment(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);

        $imatge = $this->crearImatge();

        $repository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($imatge);

        $storage
            ->expects(self::once())
            ->method('move')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                ImatgeTipus::Blog,
                self::EXTENSION_ORIGINAL,
            );

        $originalException = new \RuntimeException(
            'Error de persistència.',
        );

        $repository
            ->expects(self::once())
            ->method('update')
            ->willThrowException($originalException);

        $storage
            ->expects(self::once())
            ->method('rollbackMove')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                ImatgeTipus::Blog,
                self::EXTENSION_ORIGINAL,
            );

        $storage
            ->expects(self::never())
            ->method('commitMove');

        $useCase = new ActualitzarImatgeUseCase($repository, $storage);

        try {
            $useCase->execute(
                id: self::ID,
                sourcePath: null,
                nom: self::NOM,
                tipus: ImatgeTipus::Blog,
            );

            self::fail('S’esperava una excepció de persistència.');
        } catch (\RuntimeException $exception) {
            self::assertSame($originalException, $exception);
        }

        self::assertSame(self::FITXER, $imatge->fitxer());
    }

    public function testInformaSiNoPotEliminarElRespatllerDespresDePersistirElMoviment(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);
        $storage = $this->createMock(ImatgeStorage::class);

        $imatge = $this->crearImatge();

        $repository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($imatge);

        $storage
            ->expects(self::once())
            ->method('move')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                ImatgeTipus::Blog,
                self::EXTENSION_ORIGINAL,
            );

        $repository
            ->expects(self::once())
            ->method('update');

        $exceptionCommit = new \RuntimeException(
            'Error en eliminar el fitxer de respatller.',
        );

        $storage
            ->expects(self::once())
            ->method('commitMove')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION_ORIGINAL,
            )
            ->willThrowException($exceptionCommit);

        $storage
            ->expects(self::never())
            ->method('rollbackMove');

        $useCase = new ActualitzarImatgeUseCase($repository, $storage);

        try {
            $useCase->execute(
                id: self::ID,
                sourcePath: null,
                nom: self::NOM,
                tipus: ImatgeTipus::Blog,
            );

            self::fail('S’esperava una excepció en eliminar el fitxer de respatller.');
        } catch (\RuntimeException $exception) {
            self::assertSame(
                'La imatge s’ha actualitzat correctament a la base de dades, però no s’ha pogut eliminar el fitxer de respatller.',
                $exception->getMessage(),
            );

            self::assertSame($exceptionCommit, $exception->getPrevious());
        }

        self::assertSame(self::FITXER, $imatge->fitxer());
        self::assertSame(ImatgeTipus::Blog, $imatge->tipus());
    }

    private function crearImatge(): Imatge
    {
        return new Imatge(
            id: ImatgeId::fromString(self::ID),
            imatge: 'Barcelona',
            fitxer: self::FITXER,
            extension: self::EXTENSION_ORIGINAL,
            tipus: ImatgeTipus::Persona,
            dataImatge: null,
            any: null,
            dateCreated: new \DateTimeImmutable('2025-01-01'),
        );
    }
}
