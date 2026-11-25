<?php

declare(strict_types=1);

namespace App\Application\Ciutat\UseCase;

use App\Domain\Ciutat\ReadModel\CiutatAmbPais;
use App\Domain\Ciutat\Repository\CiutatRepository;

final class LlistarCiutatUseCase
{
    public function __construct(
        private readonly CiutatRepository $ciutatRepository,
    ) {}

    /**
     * @return list<CiutatAmbPais>
     */
    public function execute(): array
    {
        return $this->ciutatRepository->findAllAmbPais();
    }
}
