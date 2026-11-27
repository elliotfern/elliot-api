<?php

declare(strict_types=1);

namespace App\Application\Pais\UseCase;

use App\Domain\Pais\Entity\Pais;
use App\Domain\Pais\Repository\PaisRepository;

final class LlistarPaisUseCase
{
    public function __construct(
        private readonly PaisRepository $repository,
    ) {}

    /**
     * @return list<Pais>
     */
    public function execute(): array
    {
        return $this->repository->findAll();
    }
}
