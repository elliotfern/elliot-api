<?php

declare(strict_types=1);

namespace App\Application\Correu\UseCase;

use App\Domain\Correu\Repository\CorreuRepositoryInterface;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;

final readonly class MarcarMissatgeComDestacatUseCase
{
    public function __construct(
        private CorreuRepositoryInterface $correuRepository,
    ) {}

    public function execute(
        string $carpeta,
        IdentificadorMissatge $id,
        bool $destacat,
    ): void {
        $this->correuRepository->marcarComDestacat(
            $carpeta,
            $id,
            $destacat,
        );
    }
}
