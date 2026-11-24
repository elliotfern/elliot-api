<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Pais\UseCase;

use App\Application\Pais\UseCase\LlistarPaisUseCase;
use App\Domain\Pais\Entity\Pais;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Pais\ValueObject\PaisId;
use PHPUnit\Framework\TestCase;

final class LlistarPaisUseCaseTest extends TestCase
{
    public function testRetornaTotsElsPaisosDelRepositori(): void
    {
        $data = new \DateTimeImmutable('2020-01-01');

        $paisos = [
            new Pais(
                new PaisId(str_repeat("\x01", 16)),
                'España',
                $data,
                $data,
            ),
            new Pais(
                new PaisId(str_repeat("\x02", 16)),
                'Francia',
                $data,
                $data,
            ),
        ];

        $repository = $this->createMock(PaisRepository::class);
        $repository
            ->expects($this->once())
            ->method('findAll')
            ->willReturn($paisos);

        $useCase = new LlistarPaisUseCase($repository);

        $resultat = $useCase->execute();

        $this->assertSame($paisos, $resultat);
    }

    public function testRetornaUnaLlistaBuidaQuanNoHiHaPaisos(): void
    {
        $repository = $this->createMock(PaisRepository::class);
        $repository
            ->expects($this->once())
            ->method('findAll')
            ->willReturn([]);

        $useCase = new LlistarPaisUseCase($repository);

        $this->assertSame([], $useCase->execute());
    }
}
