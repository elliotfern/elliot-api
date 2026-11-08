<?php

declare(strict_types=1);

namespace App\Application\Correu\UseCase;

use App\Domain\Correu\Entity\Esborrany;
use App\Domain\Correu\Repository\EsborranyRepositoryInterface;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;

final readonly class ObtenirEsborranyUseCase
{
    public function __construct(
        private EsborranyRepositoryInterface $esborranyRepository,
    ) {}

    public function execute(
        IdentificadorMissatge $id,
    ): ?Esborrany {
        return $this->esborranyRepository->obtenir($id);
    }
}
