<?php

declare(strict_types=1);

namespace App\Application\Imatge\UseCase;

use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Repository\ImatgeRepository;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Shared\Exception\NotFoundException;

final class ObtenirImatgeUseCase
{
    public function __construct(
        private readonly ImatgeRepository $imatgeRepository,
    ) {}

    public function execute(string $id): Imatge
    {
        $imatgeId = ImatgeId::fromString($id);

        $imatge = $this->imatgeRepository->findById($imatgeId);

        if (null === $imatge) {
            throw new NotFoundException('La imatge indicada no existeix.');
        }

        return $imatge;
    }
}
