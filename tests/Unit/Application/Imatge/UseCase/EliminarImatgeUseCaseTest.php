<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Imatge\UseCase;

use App\Application\Imatge\Storage\ImatgeStorage;
use App\Application\Imatge\UseCase\EliminarImatgeUseCase;
use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\Repository\ImatgeRepository;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Shared\Exception\NotFoundException;
use PHPUnit\Framework\TestCase;

final class EliminarImatgeUseCaseTest extends TestCase
{
    private const string UUID = '019b0000-0000-7000-8000-000000000001';
    private const string FITXER = 'imatge-de-prova';
    private const string EXTENSION = 'jpg';

    /** @var ImatgeRepository&\PHPUnit\Framework\MockObject\MockObject */
    private ImatgeRepository $imatgeRepository;

    /** @var ImatgeStorage&\PHPUnit\Framework\MockObject\MockObject */
    private ImatgeStorage $imatgeStorage;

    private EliminarImatgeUseCase $useCase;

    private Imatge $imatge;

    private ImatgeId $imatgeId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->imatgeRepository = $this->createMock(ImatgeRepository::class);
        $this->imatgeStorage = $this->createMock(ImatgeStorage::class);

        $this->useCase = new EliminarImatgeUseCase(
            $this->imatgeRepository,
            $this->imatgeStorage,
        );

        $this->imatgeId = ImatgeId::fromString(self::UUID);

        $this->imatge = new Imatge(
            id: $this->imatgeId,
            imatge: 'Imatge de prova',
            fitxer: self::FITXER,
            extension: self::EXTENSION,
            tipus: ImatgeTipus::Persona,
            dataImatge: null,
            any: null,
            dateCreated: new \DateTimeImmutable('2026-01-01 10:00:00'),
        );
    }

    public function testEliminaCorrectamentUnaImatge(): void
    {
        $this->imatgeRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($this->imatge);

        $this->imatgeStorage
            ->expects(self::once())
            ->method('prepareDelete')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION,
            )
            ->willReturn(true);

        $this->imatgeRepository
            ->expects(self::once())
            ->method('delete');

        $this->imatgeStorage
            ->expects(self::once())
            ->method('commitDelete')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION,
            );

        $this->imatgeStorage
            ->expects(self::never())
            ->method('rollbackDelete');

        $this->useCase->execute(self::UUID);
    }

    public function testLlançaExcepcioQuanLaImatgeNoExisteix(): void
    {
        $this->imatgeRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn(null);

        $this->imatgeStorage
            ->expects(self::never())
            ->method('prepareDelete');

        $this->imatgeRepository
            ->expects(self::never())
            ->method('delete');

        $this->expectException(NotFoundException::class);
        $this->expectExceptionMessage(
            'La imatge indicada no existeix.',
        );

        $this->useCase->execute(self::UUID);
    }

    public function testNoEliminaLaImatgeSiFallaLaPreparacioDelFitxer(): void
    {
        $this->imatgeRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($this->imatge);

        $exception = new \RuntimeException(
            'No s’ha pogut preparar el fitxer.',
        );

        $this->imatgeStorage
            ->expects(self::once())
            ->method('prepareDelete')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION,
            )
            ->willThrowException($exception);

        $this->imatgeRepository
            ->expects(self::never())
            ->method('delete');

        $this->imatgeStorage
            ->expects(self::never())
            ->method('commitDelete');

        $this->imatgeStorage
            ->expects(self::never())
            ->method('rollbackDelete');

        try {
            $this->useCase->execute(self::UUID);
            self::fail('S’esperava una excepció.');
        } catch (\Throwable $thrown) {
            self::assertSame($exception, $thrown);
        }
    }

    public function testRestauraElFitxerSiFallaLEliminacioDeLaBaseDeDades(): void
    {
        $this->imatgeRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($this->imatge);

        $this->imatgeStorage
            ->expects(self::once())
            ->method('prepareDelete')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION,
            )
            ->willReturn(true);

        $exception = new \RuntimeException(
            'Error en eliminar el registre.',
        );

        $this->imatgeRepository
            ->expects(self::once())
            ->method('delete')
            ->willThrowException($exception);

        $this->imatgeStorage
            ->expects(self::once())
            ->method('rollbackDelete')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION,
            );

        $this->imatgeStorage
            ->expects(self::never())
            ->method('commitDelete');

        try {
            $this->useCase->execute(self::UUID);
            self::fail('S’esperava una excepció.');
        } catch (\Throwable $thrown) {
            self::assertSame($exception, $thrown);
        }
    }

    public function testLlançaExcepcioSiFallaLEliminacioILaRestauracioDelFitxer(): void
    {
        $this->imatgeRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($this->imatge);

        $this->imatgeStorage
            ->expects(self::once())
            ->method('prepareDelete')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION,
            )
            ->willReturn(true);

        $deleteException = new \RuntimeException(
            'Error en eliminar el registre.',
        );

        $rollbackException = new \RuntimeException(
            'Error en restaurar el fitxer.',
        );

        $this->imatgeRepository
            ->expects(self::once())
            ->method('delete')
            ->willThrowException($deleteException);

        $this->imatgeStorage
            ->expects(self::once())
            ->method('rollbackDelete')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION,
            )
            ->willThrowException($rollbackException);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'No s’ha pogut eliminar la imatge ni restaurar el fitxer original.',
        );

        try {
            $this->useCase->execute(self::UUID);
        } catch (\RuntimeException $exception) {
            self::assertSame($deleteException, $exception->getPrevious());

            throw $exception;
        }
    }

    public function testLlançaExcepcioSiFallaLEliminacioDefinitivaDelFitxer(): void
    {
        $this->imatgeRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($this->imatge);

        $this->imatgeStorage
            ->expects(self::once())
            ->method('prepareDelete')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION,
            )
            ->willReturn(true);

        $this->imatgeRepository
            ->expects(self::once())
            ->method('delete');

        $exception = new \RuntimeException(
            'No s’ha pogut eliminar la còpia de seguretat.',
        );

        $this->imatgeStorage
            ->expects(self::once())
            ->method('commitDelete')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION,
            )
            ->willThrowException($exception);

        $this->imatgeStorage
            ->expects(self::never())
            ->method('rollbackDelete');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'La imatge s’ha eliminat correctament de la base de dades, però no s’ha pogut eliminar definitivament el fitxer.',
        );

        try {
            $this->useCase->execute(self::UUID);
        } catch (\RuntimeException $thrown) {
            self::assertSame($exception, $thrown->getPrevious());

            throw $thrown;
        }
    }

    public function testEliminaElRegistreEncaraQueElFitxerFisicNoExisteixi(): void
    {
        $this->imatgeRepository
            ->expects(self::once())
            ->method('findById')
            ->willReturn($this->imatge);

        $this->imatgeStorage
            ->expects(self::once())
            ->method('prepareDelete')
            ->with(
                self::FITXER,
                ImatgeTipus::Persona,
                self::EXTENSION,
            )
            ->willReturn(false);

        $this->imatgeRepository
            ->expects(self::once())
            ->method('delete');

        $this->imatgeStorage
            ->expects(self::never())
            ->method('commitDelete');

        $this->imatgeStorage
            ->expects(self::never())
            ->method('rollbackDelete');

        $this->useCase->execute(self::UUID);
    }
}
