<?php

declare(strict_types=1);

namespace App\Application\Correu\UseCase;

use App\Domain\Correu\Entity\Carpeta;
use App\Domain\Correu\Repository\CorreuRepositoryInterface;

final readonly class LlistarCarpetesUseCase
{
    public function __construct(
        private CorreuRepositoryInterface $correuRepository,
    ) {}

    /**
     * @return list<Carpeta>
     */
    public function execute(): array
    {
        return $this->correuRepository->llistarCarpetes();
    }
}
