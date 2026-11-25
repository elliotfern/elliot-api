<?php

declare(strict_types=1);

namespace App\Application\Ciutat\UseCase;

use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Ciutat\Repository\CiutatRepository;
use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Pais\ValueObject\PaisId;
use App\Domain\Shared\Exception\NotFoundException;

final class ActualitzarCiutatUseCase
{
    public function __construct(
        private readonly CiutatRepository $ciutatRepository,
        private readonly PaisRepository $paisRepository,
    ) {}

    public function execute(
        string $id,
        string $nom,
        string $descripcio,
        string $paisId,
    ): Ciutat {
        $ciutatId = CiutatId::fromString($id);

        $ciutat = $this->ciutatRepository->findById($ciutatId);

        if ($ciutat === null) {
            throw new NotFoundException('La ciudad indicada no existe.');
        }

        $idPais = PaisId::fromString($paisId);

        $pais = $this->paisRepository->findById($idPais);

        if ($pais === null) {
            throw new NotFoundException('El país indicado no existe.');
        }

        $ciutat->rename($nom);
        $ciutat->updateDescripcio($descripcio);
        $ciutat->changePais($idPais);

        $this->ciutatRepository->update($ciutat);

        return $ciutat;
    }
}
