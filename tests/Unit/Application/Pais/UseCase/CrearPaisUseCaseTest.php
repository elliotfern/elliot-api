<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Pais\UseCase;

use App\Application\Pais\UseCase\CrearPaisUseCase;
use App\Application\Shared\UuidGenerator;
use App\Domain\Pais\Entity\Pais;
use App\Domain\Pais\Repository\PaisRepository;
use PHPUnit\Framework\TestCase;

final class CrearPaisUseCaseTest extends TestCase
{
    public function testCreaYPersisteUnPaisCorrectamente(): void
    {
        $uuidBinary = str_repeat("\x01", 16);

        $uuidGenerator = $this->createMock(UuidGenerator::class);
        $uuidGenerator
            ->expects($this->once())
            ->method('generateBinary')
            ->willReturn($uuidBinary);

        $repository = $this->createMock(PaisRepository::class);
        $repository
            ->expects($this->once())
            ->method('create')
            ->with($this->callback(function (Pais $pais) use ($uuidBinary): bool {
                $this->assertSame($uuidBinary, $pais->id()->value());
                $this->assertSame('España', $pais->pais());
                $this->assertSame($pais->createdAt(), $pais->updatedAt());

                return true;
            }));

        $useCase = new CrearPaisUseCase($repository, $uuidGenerator);

        $pais = $useCase->execute(' España ');

        $this->assertSame($uuidBinary, $pais->id()->value());
        $this->assertSame('España', $pais->pais());
    }

    public function testNoPersisteUnPaisConNombreVacio(): void
    {
        $uuidGenerator = $this->createMock(UuidGenerator::class);
        $uuidGenerator
            ->expects($this->once())
            ->method('generateBinary')
            ->willReturn(str_repeat("\x01", 16));

        $repository = $this->createMock(PaisRepository::class);
        $repository
            ->expects($this->never())
            ->method('create');

        $useCase = new CrearPaisUseCase($repository, $uuidGenerator);

        $this->expectException(\InvalidArgumentException::class);

        $useCase->execute('   ');
    }
}
