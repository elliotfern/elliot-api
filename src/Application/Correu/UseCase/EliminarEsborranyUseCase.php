<?php

declare(strict_types=1);

namespace App\Application\Correu\UseCase;

use App\Domain\Correu\Repository\EsborranyRepositoryInterface;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;

final readonly class EliminarEsborranyUseCase
{
    public function __construct(
        private EsborranyRepositoryInterface $esborranyRepository,
    ) {}

    public function execute(IdentificadorMissatge $id): void
    {
        $this->esborranyRepository->eliminar($id);
    }
}
