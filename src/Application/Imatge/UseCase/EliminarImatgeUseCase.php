<?php

declare(strict_types=1);

namespace App\Application\Imatge\UseCase;

use App\Application\Imatge\Storage\ImatgeStorage;
use App\Domain\Imatge\Repository\ImatgeRepository;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Shared\Exception\NotFoundException;

final readonly class EliminarImatgeUseCase
{
    public function __construct(
        private ImatgeRepository $imatgeRepository,
        private ImatgeStorage $imatgeStorage,
    ) {}

    public function execute(string $id): void
    {
        $imatgeId = ImatgeId::fromString($id);
        $imatge = $this->imatgeRepository->findById($imatgeId);

        if (null === $imatge) {
            throw new NotFoundException('La imatge indicada no existeix.');
        }

        $fitxer = $imatge->fitxer();
        $tipus = $imatge->tipus();
        $extension = $imatge->extension();

        $fitxerPreparat = $this->imatgeStorage->prepareDelete(
            $fitxer,
            $tipus,
            $extension,
        );

        try {
            $this->imatgeRepository->delete($imatgeId);
        } catch (\Throwable $exception) {
            if ($fitxerPreparat) {
                try {
                    $this->imatgeStorage->rollbackDelete(
                        $fitxer,
                        $tipus,
                        $extension,
                    );
                } catch (\Throwable $rollbackException) {
                    throw new \RuntimeException(sprintf('No s’ha pogut eliminar la imatge ni restaurar el fitxer original. Error d’eliminació: %s. Error de restauració: %s', $exception->getMessage(), $rollbackException->getMessage()), 0, $exception);
                }
            }

            throw $exception;
        }

        if (!$fitxerPreparat) {
            return;
        }

        try {
            $this->imatgeStorage->commitDelete(
                $fitxer,
                $tipus,
                $extension,
            );
        } catch (\Throwable $exception) {
            throw new \RuntimeException('La imatge s’ha eliminat correctament de la base de dades, però no s’ha pogut eliminar definitivament el fitxer.', 0, $exception);
        }
    }
}
