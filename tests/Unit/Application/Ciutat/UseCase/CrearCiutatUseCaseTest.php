<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Ciutat\UseCase;

use App\Application\Ciutat\UseCase\CrearCiutatUseCase;
use App\Application\Shared\UuidGenerator;
use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Ciutat\Repository\CiutatRepository;
use App\Domain\Pais\Entity\Pais;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Pais\ValueObject\PaisId;
use App\Domain\Shared\Exception\NotFoundException;
use PHPUnit\Framework\TestCase;

final class CrearCiutatUseCaseTest extends TestCase
{
    public function testCreaYPersisteixUnaCiutatCorrectament(): void
    {
        $uuidBinary = str_repeat("\x01", 16);

        $paisId = PaisId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a1'
        );

        $data = new \DateTimeImmutable('2026-01-01 10:00:00');

        $pais = new Pais(
            $paisId,
            'España',
            $data,
            $data
        );

        $uuidGenerator = $this->createMock(UuidGenerator::class);

        $uuidGenerator
            ->expects($this->once())
            ->method('generateBinary')
            ->willReturn($uuidBinary);

        $paisRepository = $this->createMock(PaisRepository::class);

        $paisRepository
            ->expects($this->once())
            ->method('findById')
            ->with($paisId)
            ->willReturn($pais);

        $ciutatPersistida = null;

        $ciutatRepository = $this->createMock(CiutatRepository::class);

        $ciutatRepository
            ->expects($this->once())
            ->method('create')
            ->willReturnCallback(
                function (Ciutat $ciutat) use (&$ciutatPersistida): void {
                    $ciutatPersistida = $ciutat;
                }
            );

        $useCase = new CrearCiutatUseCase(
            $ciutatRepository,
            $paisRepository,
            $uuidGenerator
        );

        $ciutat = $useCase->execute(
            ' Barcelona ',
            ' Capital de Catalunya ',
            $paisId->toString()
        );

        self::assertInstanceOf(Ciutat::class, $ciutat);
        self::assertInstanceOf(Ciutat::class, $ciutatPersistida);

        // Comprobamos el objeto devuelto.
        self::assertSame($uuidBinary, $ciutat->id()->value());
        self::assertSame('Barcelona', $ciutat->ciutat());
        self::assertSame('Capital de Catalunya', $ciutat->descripcio());
        self::assertEquals($paisId, $ciutat->paisId());

        // Comprobamos el objeto enviado al repositorio.
        self::assertSame($uuidBinary, $ciutatPersistida->id()->value());
        self::assertSame('Barcelona', $ciutatPersistida->ciutat());
        self::assertSame('Capital de Catalunya', $ciutatPersistida->descripcio());
        self::assertEquals($paisId, $ciutatPersistida->paisId());
    }

    public function testNoCreaUnaCiutatQuanElPaisNoExisteix(): void
    {
        $paisId = PaisId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a1'
        );

        $uuidGenerator = $this->createMock(UuidGenerator::class);

        $uuidGenerator
            ->expects($this->never())
            ->method('generateBinary');

        $paisRepository = $this->createMock(PaisRepository::class);

        $paisRepository
            ->expects($this->once())
            ->method('findById')
            ->with($paisId)
            ->willReturn(null);

        $ciutatRepository = $this->createMock(CiutatRepository::class);

        $ciutatRepository
            ->expects($this->never())
            ->method('create');

        $useCase = new CrearCiutatUseCase(
            $ciutatRepository,
            $paisRepository,
            $uuidGenerator
        );

        $this->expectException(NotFoundException::class);

        $useCase->execute(
            'Barcelona',
            'Capital de Catalunya',
            $paisId->toString()
        );
    }
}
