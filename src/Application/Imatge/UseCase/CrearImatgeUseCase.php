<?php

declare(strict_types=1);

namespace App\Application\Imatge\UseCase;

use App\Application\Imatge\Storage\ImatgeStorage;
use App\Application\Shared\UuidGenerator;
use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\Repository\ImatgeRepository;
use App\Domain\Imatge\ValueObject\ImatgeId;

final class CrearImatgeUseCase
{
    public function __construct(
        private readonly ImatgeRepository $imatgeRepository,
        private readonly ImatgeStorage $imatgeStorage,
        private readonly UuidGenerator $uuidGenerator,
    ) {}

    public function execute(
        string $sourcePath,
        string $nom,
        ImatgeTipus $tipus,
        ?\DateTimeImmutable $dataImatge = null,
        ?int $any = null,
    ): Imatge {
        $id = new ImatgeId(
            $this->uuidGenerator->generateBinary(),
        );

        $extension = $this->imatgeStorage->store(
            $sourcePath,
            $id,
            $tipus,
        );

        try {
            $imatge = new Imatge(
                id: $id,
                imatge: $nom,
                extension: $extension,
                tipus: $tipus,
                dataImatge: $dataImatge,
                any: $any,
                dateCreated: new \DateTimeImmutable(),
            );

            $this->imatgeRepository->create($imatge);

            return $imatge;
        } catch (\Throwable $exception) {
            try {
                $this->imatgeStorage->delete(
                    $id,
                    $tipus,
                    $extension,
                );
            } catch (\Throwable $cleanupException) {
                throw new \RuntimeException(sprintf('No s’ha pogut completar la creació de la imatge ni eliminar el fitxer físic. Error de neteja: %s', $cleanupException->getMessage()), previous: $exception);
            }

            throw $exception;
        }
    }
}
