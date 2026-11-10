<?php

declare(strict_types=1);

namespace App\Application\Correu\UseCase;

use App\Domain\Correu\Entity\MissatgePerEnviar;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;
use Psr\Log\LoggerInterface;

final readonly class EnviarEsborranyUseCase
{
    public function __construct(
        private ObtenirEsborranyUseCase $obtenirEsborranyUseCase,
        private EnviarMissatgeUseCase $enviarMissatgeUseCase,
        private EliminarEsborranyUseCase $eliminarEsborranyUseCase,
        private LoggerInterface $logger,
    ) {}

    /**
     * Envía un borrador y devuelve si se ha eliminado correctamente.
     *
     * @return bool True si el borrador se ha eliminado después del envío.
     */
    public function execute(IdentificadorMissatge $id): bool
    {
        $esborrany = $this->obtenirEsborranyUseCase->execute($id);

        if ($esborrany === null) {
            throw new \RuntimeException(
                'No se ha encontrado el borrador.'
            );
        }

        $missatge = new MissatgePerEnviar(
            destinataris: $esborrany->destinataris,
            assumpte: $esborrany->assumpte,
            contingutText: $esborrany->contingutText,
            contingutHtml: $esborrany->contingutHtml,
            copia: $esborrany->copia,
            copiaOculta: $esborrany->copiaOculta,
        );

        // Si falla SMTP, la excepción se propaga y el borrador se conserva.
        $this->enviarMissatgeUseCase->execute($missatge);

        // El borrador solo se elimina después de completar el envío.
        try {
            $this->eliminarEsborranyUseCase->execute($id);

            return true;
        } catch (\Throwable $exception) {
            $this->logger->error(
                'El mensaje se ha enviado correctamente, pero no se pudo eliminar el borrador.',
                [
                    'uid' => $id->uid,
                    'uid_validity' => $id->uidValidity,
                    'exception' => $exception,
                ],
            );

            return false;
        }
    }
}
