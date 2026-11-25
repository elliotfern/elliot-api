<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Ciutat\UseCase;

use App\Application\Ciutat\UseCase\ActualitzarCiutatUseCase;
use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Ciutat\Repository\CiutatRepository;
use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Pais\Entity\Pais;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Pais\ValueObject\PaisId;
use App\Domain\Shared\Exception\NotFoundException;
use PHPUnit\Framework\TestCase;

final class ActualitzarCiutatUseCaseTest extends TestCase
{
    public function testActualitzaUnaCiutatCorrectament(): void
    {
        $data = new \DateTimeImmutable('2026-01-01 10:00:00');

        $ciutatId = CiutatId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a1'
        );

        $paisIdOriginal = PaisId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a2'
        );

        $paisIdNou = PaisId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a3'
        );

        $ciutat = new Ciutat(
            $ciutatId,
            'Girona',
            'Descripció original',
            $paisIdOriginal,
            $data,
            $data
        );

        $paisNou = new Pais(
            $paisIdNou,
            'França',
            $data,
            $data
        );

        $ciutatRepository = $this->createMock(CiutatRepository::class);

        $ciutatRepository
            ->expects($this->once())
            ->method('findById')
            ->willReturn($ciutat);

        $ciutatActualitzada = null;

        $ciutatRepository
            ->expects($this->once())
            ->method('update')
            ->willReturnCallback(
                function (Ciutat $ciutat) use (&$ciutatActualitzada): void {
                    $ciutatActualitzada = $ciutat;
                }
            );

        $paisRepository = $this->createMock(PaisRepository::class);

        $paisRepository
            ->expects($this->once())
            ->method('findById')
            ->willReturn($paisNou);

        $useCase = new ActualitzarCiutatUseCase(
            $ciutatRepository,
            $paisRepository
        );

        $useCase->execute(
            $ciutatId->toString(),
            'Barcelona',
            'Capital de Catalunya',
            $paisIdNou->toString()
        );

        self::assertInstanceOf(Ciutat::class, $ciutatActualitzada);
        self::assertSame('Barcelona', $ciutatActualitzada->ciutat());
        self::assertSame(
            'Capital de Catalunya',
            $ciutatActualitzada->descripcio()
        );
        self::assertSame(
            $paisIdNou->toString(),
            $ciutatActualitzada->paisId()->toString()
        );
    }

    public function testNoActualitzaQuanLaCiutatNoExisteix(): void
    {
        $ciutatId = CiutatId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a1'
        );

        $paisId = PaisId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a2'
        );

        $ciutatRepository = $this->createMock(CiutatRepository::class);

        $ciutatRepository
            ->expects($this->once())
            ->method('findById')
            ->willReturn(null);

        $ciutatRepository
            ->expects($this->never())
            ->method('update');

        $paisRepository = $this->createMock(PaisRepository::class);

        $paisRepository
            ->expects($this->never())
            ->method('findById');

        $useCase = new ActualitzarCiutatUseCase(
            $ciutatRepository,
            $paisRepository
        );

        $this->expectException(NotFoundException::class);

        $useCase->execute(
            $ciutatId->toString(),
            'Barcelona',
            'Capital de Catalunya',
            $paisId->toString()
        );
    }

    public function testNoActualitzaQuanElNouPaisNoExisteix(): void
    {
        $data = new \DateTimeImmutable('2026-01-01 10:00:00');

        $ciutatId = CiutatId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a1'
        );

        $paisIdOriginal = PaisId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a2'
        );

        $paisIdInexistent = PaisId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a3'
        );

        $ciutat = new Ciutat(
            $ciutatId,
            'Girona',
            'Descripció original',
            $paisIdOriginal,
            $data,
            $data
        );

        $ciutatRepository = $this->createMock(CiutatRepository::class);

        $ciutatRepository
            ->expects($this->once())
            ->method('findById')
            ->willReturn($ciutat);

        $ciutatRepository
            ->expects($this->never())
            ->method('update');

        $paisRepository = $this->createMock(PaisRepository::class);

        $paisRepository
            ->expects($this->once())
            ->method('findById')
            ->willReturn(null);

        $useCase = new ActualitzarCiutatUseCase(
            $ciutatRepository,
            $paisRepository
        );

        $this->expectException(NotFoundException::class);

        $useCase->execute(
            $ciutatId->toString(),
            'Barcelona',
            'Capital de Catalunya',
            $paisIdInexistent->toString()
        );
    }
}
