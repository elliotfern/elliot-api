<?php

declare(strict_types=1);

namespace App\Application\Imatge\UseCase;

use App\Application\Imatge\Storage\ImatgeStorage;
use App\Application\Shared\UuidGenerator;
use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\Repository\ImatgeRepository;
use App\Domain\Imatge\ValueObject\ImatgeId;
use Symfony\Component\String\Slugger\AsciiSlugger;

final class CrearImatgeUseCase
{
    private readonly AsciiSlugger $slugger;

    public function __construct(
        private readonly ImatgeRepository $imatgeRepository,
        private readonly ImatgeStorage $imatgeStorage,
        private readonly UuidGenerator $uuidGenerator,
    ) {
        $this->slugger = new AsciiSlugger();
    }

    public function execute(
        string $sourcePath,
        string $nom,
        ImatgeTipus $tipus,
        ?\DateTimeImmutable $dataImatge = null,
        ?int $any = null,
    ): Imatge {
        $fitxerBase = $this->slugger
            ->slug($nom)
            ->lower()
            ->toString();

        if ('' === $fitxerBase) {
            throw new \InvalidArgumentException('El nom de la imatge no permet generar un nom de fitxer vàlid.');
        }

        $fitxer = $this->generarFitxerDisponible(
            $fitxerBase,
            $tipus,
        );

        $id = new ImatgeId(
            $this->uuidGenerator->generateBinary(),
        );

        $extension = $this->imatgeStorage->store(
            $sourcePath,
            $fitxer,
            $tipus,
        );

        try {
            $imatge = new Imatge(
                id: $id,
                fitxer: $fitxer,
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
                    $fitxer,
                    $tipus,
                    $extension,
                );
            } catch (\Throwable $cleanupException) {
                throw new \RuntimeException(sprintf('No s’ha pogut completar la creació de la imatge ni eliminar el fitxer físic. Error de neteja: %s', $cleanupException->getMessage()), previous: $exception);
            }

            throw $exception;
        }
    }

    private function generarFitxerDisponible(
        string $fitxerBase,
        ImatgeTipus $tipus,
    ): string {
        $fitxer = $fitxerBase;
        $sufix = 2;

        while ($this->imatgeRepository->existsByFitxerAndTipus(
            $fitxer,
            $tipus,
        )) {
            $fitxer = $fitxerBase.'-'.$sufix;
            ++$sufix;
        }

        return $fitxer;
    }
}
