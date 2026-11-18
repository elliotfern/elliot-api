<?php

declare(strict_types=1);

namespace App\Application\Correu\UseCase;

use App\Domain\Correu\Repository\CorreuRepositoryInterface;
use App\Domain\Correu\ValueObject\ContingutAdjunt;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;

final readonly class ObtenirAdjuntUseCase
{
    public function __construct(
        private CorreuRepositoryInterface $correuRepository,
    ) {}

    public function execute(
        string $carpeta,
        IdentificadorMissatge $id,
        string $identificadorAdjunt,
        bool $inline = false,
    ): ?ContingutAdjunt {
        return $this->correuRepository->obtenirAdjunt(
            $carpeta,
            $id,
            $identificadorAdjunt,
            $inline,
        );
    }
}
