<?php

declare(strict_types=1);

namespace App\Application\Persona\UseCase;

use App\Application\Imatge\UseCase\CrearImatgeUseCase;
use App\Application\Imatge\UseCase\EliminarImatgeUseCase;
use App\Application\Persona\Dto\ActualizarPersonaInput;
use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Persona\Entity\Persona;

final readonly class ActualizarPersonaAmbImatgeUseCase
{
    public function __construct(
        private ActualizarPersonaUseCase $actualizarPersonaUseCase,
        private CrearImatgeUseCase $crearImatgeUseCase,
        private EliminarImatgeUseCase $eliminarImatgeUseCase,
    ) {}

    public function execute(
        string $id,
        ActualizarPersonaInput $input,
        ?string $sourcePath,
        ?string $nomImatge,
    ): Persona {
        if (null === $sourcePath) {
            return $this->actualizarPersonaUseCase->execute($id, $input);
        }

        $nomImatge = trim((string) $nomImatge);

        if ('' === $nomImatge) {
            throw new \InvalidArgumentException('Cal indicar el nom descriptiu de la imatge.');
        }

        $imatge = $this->crearImatgeUseCase->execute(
            sourcePath: $sourcePath,
            nom: $nomImatge,
            tipus: ImatgeTipus::Persona,
        );

        return $this->actualitzarPersonaAmbImatgeNova(
            $id,
            $input,
            $imatge,
        );
    }

    private function actualitzarPersonaAmbImatgeNova(
        string $id,
        ActualizarPersonaInput $input,
        Imatge $imatge,
    ): Persona {
        try {
            return $this->actualizarPersonaUseCase->execute(
                $id,
                $input->withImatgeId($imatge->id()->toString()),
            );
        } catch (\Throwable $exception) {
            try {
                $this->eliminarImatgeUseCase->execute(
                    $imatge->id()->toString(),
                );
            } catch (\Throwable $cleanupException) {
                throw new \RuntimeException(sprintf('No s’ha pogut actualitzar la persona i tampoc eliminar la imatge creada. Error de neteja: %s', $cleanupException->getMessage()), 0, $exception);
            }

            throw $exception;
        }
    }
}
