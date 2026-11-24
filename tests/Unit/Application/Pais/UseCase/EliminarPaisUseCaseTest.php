<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Pais\UseCase;

use App\Application\Pais\Exception\PaisNoTrobatException;
use App\Application\Pais\UseCase\EliminarPaisUseCase;
use App\Domain\Pais\Entity\Pais;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Pais\ValueObject\PaisId;
use PHPUnit\Framework\TestCase;

final class EliminarPaisUseCaseTest extends TestCase
{
    public function testEliminaUnPaisExistent(): void
    {
        $id = new PaisId(str_repeat("\x01", 16));
        $data = new \DateTimeImmutable('2020-01-01');

        $pais = new Pais(
            $id,
            'España',
            $data,
            $data,
        );

        $repository = $this->createMock(PaisRepository::class);

        $repository
            ->expects($this->once())
            ->method('findById')
            ->with($id)
            ->willReturn($pais);

        $repository
            ->expects($this->once())
            ->method('delete')
            ->with($id);

        $useCase = new EliminarPaisUseCase($repository);

        $resultat = $useCase->execute($id);

        $this->assertNull($resultat);
    }

    public function testNoEliminaUnPaisInexistent(): void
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
            ->method('delete');

        $useCase = new EliminarPaisUseCase($repository);

        $this->expectException(PaisNoTrobatException::class);

        $useCase->execute($id);
    }
}
