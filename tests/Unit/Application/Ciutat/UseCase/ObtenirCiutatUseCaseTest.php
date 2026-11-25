<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Ciutat\UseCase;

use App\Application\Ciutat\UseCase\ObtenirCiutatUseCase;
use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Ciutat\Repository\CiutatRepository;
use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Pais\ValueObject\PaisId;
use App\Domain\Shared\Exception\NotFoundException;
use PHPUnit\Framework\TestCase;

final class ObtenirCiutatUseCaseTest extends TestCase
{
    public function testObteUnaCiutatCorrectament(): void
    {
        $ciutatId = CiutatId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a1'
        );

        $paisId = PaisId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a2'
        );

        $data = new \DateTimeImmutable('2026-01-01 10:00:00');

        $ciutatEsperada = new Ciutat(
            $ciutatId,
            'Barcelona',
            'Capital de Catalunya',
            $paisId,
            $data,
            $data
        );

        $repository = $this->createMock(CiutatRepository::class);

        $repository
            ->expects($this->once())
            ->method('findById')
            ->with($this->callback(
                fn(CiutatId $id): bool => $id->toString() === $ciutatId->toString()
            ))
            ->willReturn($ciutatEsperada);

        $useCase = new ObtenirCiutatUseCase($repository);

        $resultat = $useCase->execute($ciutatId->toString());

        self::assertSame($ciutatEsperada, $resultat);
        self::assertSame('Barcelona', $resultat->ciutat());
        self::assertSame('Capital de Catalunya', $resultat->descripcio());
        self::assertSame($paisId->toString(), $resultat->paisId()->toString());
    }

    public function testLlançaNotFoundExceptionQuanLaCiutatNoExisteix(): void
    {
        $ciutatId = CiutatId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a1'
        );

        $repository = $this->createMock(CiutatRepository::class);

        $repository
            ->expects($this->once())
            ->method('findById')
            ->with($this->callback(
                fn(CiutatId $id): bool => $id->toString() === $ciutatId->toString()
            ))
            ->willReturn(null);

        $useCase = new ObtenirCiutatUseCase($repository);

        $this->expectException(NotFoundException::class);

        $useCase->execute($ciutatId->toString());
    }
}
