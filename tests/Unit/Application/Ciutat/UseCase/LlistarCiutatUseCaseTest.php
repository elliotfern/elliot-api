<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Ciutat\UseCase;

use App\Application\Ciutat\UseCase\LlistarCiutatUseCase;
use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Ciutat\ReadModel\CiutatAmbPais;
use App\Domain\Ciutat\Repository\CiutatRepository;
use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Pais\ValueObject\PaisId;
use PHPUnit\Framework\TestCase;

final class LlistarCiutatUseCaseTest extends TestCase
{
    public function testLlistaTotesLesCiutatsAmbElPais(): void
    {
        $data = new \DateTimeImmutable('2026-01-01 10:00:00');

        $paisId = PaisId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a1'
        );

        $ciutat = new Ciutat(
            CiutatId::fromString(
                '019710e4-90e4-735f-896a-f9d11d7106a2'
            ),
            'Barcelona',
            'Capital de Catalunya',
            $paisId,
            $data,
            $data
        );

        $ciutatAmbPais = new CiutatAmbPais(
            $ciutat,
            'España'
        );

        $repository = $this->createMock(CiutatRepository::class);

        $repository
            ->expects($this->once())
            ->method('findAllAmbPais')
            ->willReturn([$ciutatAmbPais]);

        $useCase = new LlistarCiutatUseCase($repository);

        $resultat = $useCase->execute();

        self::assertCount(1, $resultat);
        self::assertInstanceOf(CiutatAmbPais::class, $resultat[0]);
        self::assertSame('Barcelona', $resultat[0]->ciutat->ciutat());
        self::assertSame('España', $resultat[0]->pais);
    }

    public function testRetornaLlistaBuidaQuanNoHiHaCiutats(): void
    {
        $repository = $this->createMock(CiutatRepository::class);

        $repository
            ->expects($this->once())
            ->method('findAllAmbPais')
            ->willReturn([]);

        $useCase = new LlistarCiutatUseCase($repository);

        $resultat = $useCase->execute();

        self::assertSame([], $resultat);
    }
}
