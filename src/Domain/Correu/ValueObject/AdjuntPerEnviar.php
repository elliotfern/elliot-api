<?php

declare(strict_types=1);

namespace App\Domain\Correu\ValueObject;

final readonly class AdjuntPerEnviar
{
    public function __construct(
        public string $nomFitxer,
        public string $contingut,
        public string $tipusMime,
    ) {
        $this->validarNomFitxer();
        $this->validarTipusMime();
    }

    private function validarNomFitxer(): void
    {
        if (trim($this->nomFitxer) === '') {
            throw new \InvalidArgumentException(
                'El nombre del archivo adjunto no puede estar vacío.'
            );
        }

        if (
            preg_match('/[\/\\\\\x00-\x1F\x7F]/', $this->nomFitxer) === 1
        ) {
            throw new \InvalidArgumentException(
                'El nombre del archivo adjunto no es válido.'
            );
        }
    }

    private function validarTipusMime(): void
    {
        if (
            preg_match(
                '/^[a-z0-9][a-z0-9!#$&^_.+-]*\/[a-z0-9][a-z0-9!#$&^_.+-]*$/i',
                $this->tipusMime,
            ) !== 1
        ) {
            throw new \InvalidArgumentException(
                'El tipo MIME del archivo adjunto no es válido.'
            );
        }
    }
}
