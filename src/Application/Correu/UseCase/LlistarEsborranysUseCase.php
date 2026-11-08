<?php

declare(strict_types=1);

namespace App\Application\Correu\UseCase;

use App\Domain\Correu\Entity\Esborrany;
use App\Domain\Correu\Repository\EsborranyRepositoryInterface;

final readonly class LlistarEsborranysUseCase
{
    public function __construct(
        private EsborranyRepositoryInterface $esborranyRepository,
    ) {}

    /**
     * @return list<Esborrany>
     */
    public function execute(): array
    {
        return $this->esborranyRepository->llistar();
    }
}
