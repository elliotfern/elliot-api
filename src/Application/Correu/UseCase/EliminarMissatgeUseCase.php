<?php

declare(strict_types=1);

namespace App\Application\Correu\UseCase;

use App\Domain\Correu\Repository\CorreuRepositoryInterface;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;

final readonly class EliminarMissatgeUseCase
{
    public function __construct(
        private CorreuRepositoryInterface $correuRepository,
    ) {}

    public function execute(
        string $carpeta,
        IdentificadorMissatge $id,
    ): void {
        $this->correuRepository->eliminarMissatge(
            $carpeta,
            $id,
        );
    }
}
