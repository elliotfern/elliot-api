<?php

declare(strict_types=1);

namespace App\Application\Correu\UseCase;

use App\Domain\Correu\Entity\Missatge;
use App\Domain\Correu\Repository\CorreuRepositoryInterface;
use App\Domain\Correu\ValueObject\Paginacio;

final readonly class LlistarMissatgesUseCase
{
    public function __construct(
        private CorreuRepositoryInterface $correuRepository,
    ) {}

    /**
     * @return list<Missatge>
     */
    public function execute(
        string $carpeta,
        Paginacio $paginacio,
    ): array {
        return $this->correuRepository->llistarMissatges(
            $carpeta,
            $paginacio,
        );
    }
}
