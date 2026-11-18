<?php

declare(strict_types=1);

namespace App\Application\Correu\UseCase;

use App\Domain\Correu\Repository\CorreuRepositoryInterface;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;

final readonly class EliminarMissatgeDefinitivamentUseCase
{
    public function __construct(
        private CorreuRepositoryInterface $correuRepository,
    ) {}

    public function execute(
        string $carpeta,
        IdentificadorMissatge $identificador,
    ): void {
        $this->correuRepository->eliminarMissatgeDefinitivament(
            $carpeta,
            $identificador,
        );
    }
}
