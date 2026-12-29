<?php

declare(strict_types=1);

namespace App\Application\Persona\UseCase;

use App\Application\Imatge\UseCase\CrearImatgeUseCase;
use App\Application\Imatge\UseCase\EliminarImatgeUseCase;
use App\Application\Persona\Dto\CrearPersonaInput;
use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;

final readonly class CrearPersonaAmbImatgeUseCase
{
    public function __construct(
        private CrearPersonaUseCase $crearPersonaUseCase,
        private CrearImatgeUseCase $crearImatgeUseCase,
        private EliminarImatgeUseCase $eliminarImatgeUseCase,
    ) {}

    public function execute(
        CrearPersonaInput $input,
        ?string $sourcePath,
        ?string $nomImatge,
    ): \App\Domain\Persona\Entity\Persona {
        if (null === $sourcePath) {
            return $this->crearPersonaUseCase->execute($input);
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

        return $this->crearPersonaAmbImatgeNova($input, $imatge);
    }

    private function crearPersonaAmbImatgeNova(
        CrearPersonaInput $input,
        Imatge $imatge,
    ): \App\Domain\Persona\Entity\Persona {
        try {
            return $this->crearPersonaUseCase->execute(
                $input->withImatgeId($imatge->id()->toString()),
            );
        } catch (\Throwable $exception) {
            try {
                $this->eliminarImatgeUseCase->execute(
                    $imatge->id()->toString(),
                );
            } catch (\Throwable $cleanupException) {
                throw new \RuntimeException(sprintf('No s’ha pogut desar la persona i tampoc eliminar la imatge creada. Error de neteja: %s', $cleanupException->getMessage()), 0, $exception);
            }

            throw $exception;
        }
    }
}
