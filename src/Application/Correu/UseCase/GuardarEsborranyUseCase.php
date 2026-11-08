<?php

declare(strict_types=1);

namespace App\Application\Correu\UseCase;

use App\Domain\Correu\Entity\Esborrany;
use App\Domain\Correu\Repository\EsborranyRepositoryInterface;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;

final readonly class GuardarEsborranyUseCase
{
    public function __construct(
        private EsborranyRepositoryInterface $esborranyRepository,
    ) {}

    public function execute(
        Esborrany $esborrany,
    ): IdentificadorMissatge {
        return $this->esborranyRepository->guardar($esborrany);
    }
}
