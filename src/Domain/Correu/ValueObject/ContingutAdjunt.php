<?php

declare(strict_types=1);

namespace App\Domain\Correu\ValueObject;

final readonly class ContingutAdjunt
{
    public function __construct(
        public string $contingut,
        public string $nomFitxer,
        public string $tipusMime,
    ) {
        if (trim($this->nomFitxer) === '') {
            throw new \InvalidArgumentException(
                'El nombre del adjunto no puede estar vacío.'
            );
        }

        if (trim($this->tipusMime) === '') {
            throw new \InvalidArgumentException(
                'El tipo MIME del adjunto no puede estar vacío.'
            );
        }
    }
}
