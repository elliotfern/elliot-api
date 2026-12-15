<?php

declare(strict_types=1);

namespace App\Application\Imatge\UseCase;

use App\Application\Imatge\Storage\ImatgeStorage;
use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\Repository\ImatgeRepository;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Shared\Exception\NotFoundException;

final readonly class ActualitzarImatgeUseCase
{
    public function __construct(
        private ImatgeRepository $imatgeRepository,
        private ImatgeStorage $imatgeStorage,
    ) {}

    public function execute(
        string $id,
        string $sourcePath,
        string $nom,
        ImatgeTipus $tipus,
        ?\DateTimeImmutable $dataImatge = null,
        ?int $any = null,
    ): Imatge {
        $imatgeId = ImatgeId::fromString($id);

        $imatge = $this->imatgeRepository->findById($imatgeId);

        if (null === $imatge) {
            throw new NotFoundException('La imatge indicada no existeix.');
        }

        $tipusOriginal = $imatge->tipus();
        $extensionOriginal = $imatge->extension();

        // Substituïm el fitxer físic, conservant temporalment l'original.
        $extensionNova = $this->imatgeStorage->replace(
            $sourcePath,
            $imatgeId,
            $tipusOriginal,
            $extensionOriginal,
            $tipus,
        );

        try {
            // Actualitzem les dades de l'entitat.
            $imatge->rename($nom);
            $imatge->changeTipus($tipus);
            $imatge->changeDataImatge($dataImatge, $any);
            $imatge->changeExtension($extensionNova);

            // Persistim els canvis.
            $this->imatgeRepository->update($imatge);
        } catch (\Throwable $exception) {
            try {
                // Si falla l'actualització, recuperem el fitxer original.
                $this->imatgeStorage->rollbackReplacement(
                    $imatgeId,
                    $tipusOriginal,
                    $extensionOriginal,
                    $tipus,
                    $extensionNova,
                );
            } catch (\Throwable $rollbackException) {
                throw new \RuntimeException(sprintf('No s’ha pogut actualitzar la imatge ni restaurar el fitxer original. Error d’actualització: %s. Error de restauració: %s', $exception->getMessage(), $rollbackException->getMessage()), 0, $exception);
            }

            throw $exception;
        }

        // La base de dades ja està actualitzada. Eliminem el respatller.
        try {
            $this->imatgeStorage->commitReplacement(
                $imatgeId,
                $tipusOriginal,
                $extensionOriginal,
            );
        } catch (\Throwable $exception) {
            throw new \RuntimeException('La imatge s’ha actualitzat correctament a la base de dades, però no s’ha pogut eliminar el fitxer de respatller.', 0, $exception);
        }

        return $imatge;
    }
}
