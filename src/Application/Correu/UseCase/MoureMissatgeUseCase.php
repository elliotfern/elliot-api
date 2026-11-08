<?php

declare(strict_types=1);

namespace App\Application\Correu\UseCase;

use App\Domain\Correu\Repository\CorreuRepositoryInterface;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;

final readonly class MoureMissatgeUseCase
{
    public function __construct(
        private CorreuRepositoryInterface $correuRepository,
    ) {}

    public function execute(
        string $carpetaOrigen,
        string $carpetaDesti,
        IdentificadorMissatge $id,
    ): IdentificadorMissatge {
        return $this->correuRepository->moureMissatge(
            $carpetaOrigen,
            $carpetaDesti,
            $id,
        );
    }
}
