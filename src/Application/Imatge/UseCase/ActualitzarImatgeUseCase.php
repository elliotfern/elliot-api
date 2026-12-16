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
        ?string $sourcePath,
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

        $fitxer = $imatge->fitxer();
        $tipusOriginal = $imatge->tipus();
        $extensionOriginal = $imatge->extension();

        $fitxerSubstituit = null !== $sourcePath;
        $tipusCanviat = $tipusOriginal !== $tipus;

        $extensionNova = $extensionOriginal;

        if (null !== $sourcePath) {
            $extensionNova = $this->imatgeStorage->replace(
                $sourcePath,
                $fitxer,
                $tipusOriginal,
                $extensionOriginal,
                $tipus,
            );
        } elseif ($tipusCanviat) {
            $this->imatgeStorage->move(
                $fitxer,
                $tipusOriginal,
                $tipus,
                $extensionOriginal,
            );
        }

        try {
            $imatge->rename($nom);
            $imatge->changeTipus($tipus);
            $imatge->changeDataImatge($dataImatge, $any);
            $imatge->changeExtension($extensionNova);

            $this->imatgeRepository->update($imatge);
        } catch (\Throwable $exception) {
            if ($fitxerSubstituit) {
                try {
                    $this->imatgeStorage->rollbackReplacement(
                        $fitxer,
                        $tipusOriginal,
                        $extensionOriginal,
                        $tipus,
                        $extensionNova,
                    );
                } catch (\Throwable $rollbackException) {
                    throw new \RuntimeException(sprintf('No s’ha pogut actualitzar la imatge ni restaurar el fitxer original. Error d’actualització: %s. Error de restauració: %s', $exception->getMessage(), $rollbackException->getMessage()), 0, $exception);
                }
            } elseif ($tipusCanviat) {
                try {
                    $this->imatgeStorage->rollbackMove(
                        $fitxer,
                        $tipusOriginal,
                        $tipus,
                        $extensionOriginal,
                    );
                } catch (\Throwable $rollbackException) {
                    throw new \RuntimeException(sprintf('No s’ha pogut actualitzar la imatge ni restaurar el fitxer original. Error d’actualització: %s. Error de restauració: %s', $exception->getMessage(), $rollbackException->getMessage()), 0, $exception);
                }
            }

            throw $exception;
        }

        try {
            if ($fitxerSubstituit) {
                $this->imatgeStorage->commitReplacement(
                    $fitxer,
                    $tipusOriginal,
                    $extensionOriginal,
                );
            } elseif ($tipusCanviat) {
                $this->imatgeStorage->commitMove(
                    $fitxer,
                    $tipusOriginal,
                    $extensionOriginal,
                );
            }
        } catch (\Throwable $exception) {
            throw new \RuntimeException('La imatge s’ha actualitzat correctament a la base de dades, però no s’ha pogut eliminar el fitxer de respatller.', 0, $exception);
        }

        return $imatge;
    }
}
