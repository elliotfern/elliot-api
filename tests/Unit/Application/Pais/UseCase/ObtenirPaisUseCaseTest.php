<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Pais\UseCase;

use App\Application\Pais\Exception\PaisNoTrobatException;
use App\Application\Pais\UseCase\ObtenirPaisUseCase;
use App\Domain\Pais\Entity\Pais;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Pais\ValueObject\PaisId;
use PHPUnit\Framework\TestCase;

final class ObtenirPaisUseCaseTest extends TestCase
{
    public function testObteUnPaisExistent(): void
    {
        $id = new PaisId(str_repeat("\x01", 16));
        $pais = new Pais(
            $id,
            'España',
            new \DateTimeImmutable('2020-01-01'),
            new \DateTimeImmutable('2020-01-01'),
        );

        $repository = $this->createMock(PaisRepository::class);
        $repository
            ->expects($this->once())
            ->method('findById')
            ->with($id)
            ->willReturn($pais);

        $useCase = new ObtenirPaisUseCase($repository);

        $resultat = $useCase->execute($id);

        $this->assertSame($pais, $resultat);
    }

    public function testLlançaExcepcioQuanElPaisNoExisteix(): void
    {
        $id = new PaisId(str_repeat("\x01", 16));

        $repository = $this->createMock(PaisRepository::class);
        $repository
            ->expects($this->once())
            ->method('findById')
            ->with($id)
            ->willReturn(null);

        $useCase = new ObtenirPaisUseCase($repository);

        $this->expectException(PaisNoTrobatException::class);

        $useCase->execute($id);
    }
}
