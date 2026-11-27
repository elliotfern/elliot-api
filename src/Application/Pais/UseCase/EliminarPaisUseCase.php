<?php

declare(strict_types=1);

namespace App\Application\Pais\UseCase;

use App\Application\Pais\Exception\PaisNoTrobatException;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Pais\ValueObject\PaisId;

final class EliminarPaisUseCase
{
    public function __construct(
        private readonly PaisRepository $repository,
    ) {}

    public function execute(PaisId $id): void
    {
        $pais = $this->repository->findById($id);

        if (null === $pais) {
            throw PaisNoTrobatException::ambId($id->toString());
        }

        $this->repository->delete($id);
    }
}
