<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Ciutat\UseCase;

use App\Application\Ciutat\UseCase\EliminarCiutatUseCase;
use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Ciutat\Repository\CiutatRepository;
use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Pais\ValueObject\PaisId;
use App\Domain\Shared\Exception\NotFoundException;
use PHPUnit\Framework\TestCase;

final class EliminarCiutatUseCaseTest extends TestCase
{
    public function testEliminaUnaCiutatCorrectament(): void
    {
        $data = new \DateTimeImmutable('2026-01-01 10:00:00');

        $ciutatId = CiutatId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a1'
        );

        $paisId = PaisId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a2'
        );

        $ciutat = new Ciutat(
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
                fn(CiutatId $id): bool =>
                $id->toString() === $ciutatId->toString()
            ))
            ->willReturn($ciutat);

        $repository
            ->expects($this->once())
            ->method('delete')
            ->with($this->callback(
                fn(CiutatId $id): bool =>
                $id->toString() === $ciutatId->toString()
            ));

        $useCase = new EliminarCiutatUseCase($repository);

        $useCase->execute($ciutatId->toString());
    }

    public function testNoEliminaQuanLaCiutatNoExisteix(): void
    {
        $ciutatId = CiutatId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a1'
        );

        $repository = $this->createMock(CiutatRepository::class);

        $repository
            ->expects($this->once())
            ->method('findById')
            ->willReturn(null);

        $repository
            ->expects($this->never())
            ->method('delete');

        $useCase = new EliminarCiutatUseCase($repository);

        $this->expectException(NotFoundException::class);

        $useCase->execute($ciutatId->toString());
    }
}
