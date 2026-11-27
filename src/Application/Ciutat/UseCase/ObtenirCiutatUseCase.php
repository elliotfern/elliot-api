<?php

declare(strict_types=1);

namespace App\Application\Ciutat\UseCase;

use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Ciutat\Repository\CiutatRepository;
use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Shared\Exception\NotFoundException;

final class ObtenirCiutatUseCase
{
    public function __construct(
        private readonly CiutatRepository $repository,
    ) {}

    public function execute(string $id): Ciutat
    {
        $ciutatId = CiutatId::fromString($id);

        $ciutat = $this->repository->findById($ciutatId);

        if (null === $ciutat) {
            throw new NotFoundException('La ciudad indicada no existe.');
        }

        return $ciutat;
    }
}
