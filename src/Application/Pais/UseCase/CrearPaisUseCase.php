<?php

declare(strict_types=1);

namespace App\Application\Pais\UseCase;

use App\Application\Shared\UuidGenerator;
use App\Domain\Pais\Entity\Pais;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Pais\ValueObject\PaisId;

final class CrearPaisUseCase
{
    public function __construct(
        private readonly PaisRepository $repository,
        private readonly UuidGenerator $uuidGenerator,
    ) {}

    public function execute(string $nom): Pais
    {
        $ara = new \DateTimeImmutable();

        $pais = new Pais(
            id: new PaisId($this->uuidGenerator->generateBinary()),
            pais: $nom,
            createdAt: $ara,
            updatedAt: $ara,
        );

        $this->repository->create($pais);

        return $pais;
    }
}
