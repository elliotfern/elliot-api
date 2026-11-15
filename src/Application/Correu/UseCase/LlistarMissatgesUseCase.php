<?php

declare(strict_types=1);

namespace App\Application\Correu\UseCase;

use App\Domain\Correu\Repository\CorreuRepositoryInterface;
use App\Domain\Correu\ValueObject\Paginacio;
use App\Domain\Correu\ValueObject\ResultatLlistarMissatges;

final readonly class LlistarMissatgesUseCase
{
    public function __construct(
        private CorreuRepositoryInterface $correuRepository,
    ) {}

    public function execute(
        string $carpeta,
        Paginacio $paginacio,
    ): ResultatLlistarMissatges {
        return $this->correuRepository->llistarMissatges(
            $carpeta,
            $paginacio,
        );
    }
}
