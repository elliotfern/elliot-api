<?php

declare(strict_types=1);

namespace App\Application\Ciutat\UseCase;

use App\Application\Shared\UuidGenerator;
use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Ciutat\Repository\CiutatRepository;
use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Pais\ValueObject\PaisId;
use App\Domain\Shared\Exception\NotFoundException;

final class CrearCiutatUseCase
{
    public function __construct(
        private readonly CiutatRepository $ciutatRepository,
        private readonly PaisRepository $paisRepository,
        private readonly UuidGenerator $uuidGenerator,
    ) {}

    public function execute(
        string $nom,
        string $descripcio,
        string $paisId,
    ): Ciutat {
        $idPais = PaisId::fromString($paisId);

        $pais = $this->paisRepository->findById($idPais);

        if ($pais === null) {
            throw new NotFoundException('El país indicado no existe.');
        }

        $ara = new \DateTimeImmutable();

        $ciutat = new Ciutat(
            id: new CiutatId($this->uuidGenerator->generateBinary()),
            ciutat: $nom,
            descripcio: $descripcio,
            paisId: $idPais,
            createdAt: $ara,
            updatedAt: $ara,
        );

        $this->ciutatRepository->create($ciutat);

        return $ciutat;
    }
}
