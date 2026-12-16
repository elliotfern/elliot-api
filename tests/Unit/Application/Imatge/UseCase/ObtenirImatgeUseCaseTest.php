<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Imatge\UseCase;

use App\Application\Imatge\UseCase\ObtenirImatgeUseCase;
use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\Repository\ImatgeRepository;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Shared\Exception\NotFoundException;
use PHPUnit\Framework\TestCase;

final class ObtenirImatgeUseCaseTest extends TestCase
{
    private const string UUID = '019b8f4a-7c2d-7a31-9b52-123456789abc';

    private const string FITXER = 'barcelona';

    public function testObteImatgeCorrectament(): void
    {
        $imatgeId = ImatgeId::fromString(self::UUID);
        $imatge = $this->crearImatge($imatgeId);

        $repository = $this->createMock(ImatgeRepository::class);

        $repository
            ->expects(self::once())
            ->method('findById')
            ->with(self::callback(
                static fn (ImatgeId $id): bool => self::UUID === $id->toString(),
            ))
            ->willReturn($imatge);

        $useCase = new ObtenirImatgeUseCase($repository);

        $resultat = $useCase->execute(self::UUID);

        self::assertSame($imatge, $resultat);
        self::assertSame(self::UUID, $resultat->id()->toString());
        self::assertSame(self::FITXER, $resultat->fitxer());
        self::assertSame('Barcelona', $resultat->imatge());
        self::assertSame(ImatgeTipus::Persona, $resultat->tipus());
    }

    public function testLlanaExcepcioSiLaImatgeNoExisteix(): void
    {
        $repository = $this->createMock(ImatgeRepository::class);

        $repository
            ->expects(self::once())
            ->method('findById')
            ->with(self::callback(
                static fn (ImatgeId $id): bool => self::UUID === $id->toString(),
            ))
            ->willReturn(null);

        $useCase = new ObtenirImatgeUseCase($repository);

        $this->expectException(NotFoundException::class);
        $this->expectExceptionMessage('La imatge indicada no existeix.');

        $useCase->execute(self::UUID);
    }

    public function testRetornaLaImatgeIdentificadaPelUuidRebut(): void
    {
        $uuid = '019b8f4a-7c2d-7a31-9b52-123456789abd';
        $imatge = $this->crearImatge(ImatgeId::fromString($uuid));

        $repository = $this->createMock(ImatgeRepository::class);

        $repository
            ->expects(self::once())
            ->method('findById')
            ->with(self::callback(
                static fn (ImatgeId $id): bool => $uuid === $id->toString(),
            ))
            ->willReturn($imatge);

        $useCase = new ObtenirImatgeUseCase($repository);

        $resultat = $useCase->execute($uuid);

        self::assertSame($uuid, $resultat->id()->toString());
        self::assertSame(self::FITXER, $resultat->fitxer());
    }

    private function crearImatge(ImatgeId $id): Imatge
    {
        return new Imatge(
            id: $id,
            fitxer: self::FITXER,
            imatge: 'Barcelona',
            extension: 'jpg',
            tipus: ImatgeTipus::Persona,
            dataImatge: new \DateTimeImmutable('2026-01-15 12:30:00'),
            any: null,
            dateCreated: new \DateTimeImmutable('2026-01-01'),
        );
    }
}
