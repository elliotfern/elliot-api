<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Pais\UseCase;

use App\Application\Pais\Exception\PaisNoTrobatException;
use App\Application\Pais\UseCase\ActualitzarPaisUseCase;
use App\Domain\Pais\Entity\Pais;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Pais\ValueObject\PaisId;
use PHPUnit\Framework\TestCase;

final class ActualitzarPaisUseCaseTest extends TestCase
{
    public function testActualitzaUnPaisExistent(): void
    {
        $id = new PaisId(str_repeat("\x01", 16));
        $dataOriginal = new \DateTimeImmutable('2020-01-01');

        $pais = new Pais(
            $id,
            'España',
            $dataOriginal,
            $dataOriginal,
        );

        $repository = $this->createMock(PaisRepository::class);

        $repository
            ->expects($this->once())
            ->method('findById')
            ->with($id)
            ->willReturn($pais);

        $repository
            ->expects($this->once())
            ->method('update')
            ->with($this->callback(function (Pais $pais): bool {
                $this->assertSame('Francia', $pais->pais());

                return true;
            }));

        $useCase = new ActualitzarPaisUseCase($repository);

        $resultat = $useCase->execute($id, ' Francia ');

        $this->assertSame($pais, $resultat);
        $this->assertSame('Francia', $resultat->pais());
        $this->assertGreaterThan(
            $dataOriginal->getTimestamp(),
            $resultat->updatedAt()->getTimestamp(),
        );
        $this->assertSame($dataOriginal, $resultat->createdAt());
    }

    public function testNoActualitzaUnPaisInexistent(): void
    {
        $id = new PaisId(str_repeat("\x01", 16));

        $repository = $this->createMock(PaisRepository::class);

        $repository
            ->expects($this->once())
            ->method('findById')
            ->with($id)
            ->willReturn(null);

        $repository
            ->expects($this->never())
            ->method('update');

        $useCase = new ActualitzarPaisUseCase($repository);

        $this->expectException(PaisNoTrobatException::class);

        $useCase->execute($id, 'Francia');
    }
}
