<?php

declare(strict_types=1);

namespace App\Domain\Correu\ValueObject;

final readonly class AdjuntMissatge
{
    public function __construct(
        public string $identificador,
        public string $nomFitxer,
        public string $tipusMime,
        public ?int $mida,
        public ?string $contentId = null,
    ) {
        if (trim($this->identificador) === '') {
            throw new \InvalidArgumentException(
                'El identificador del adjunto no puede estar vacío.'
            );
        }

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

        if ($this->mida !== null && $this->mida < 0) {
            throw new \InvalidArgumentException(
                'El tamaño del adjunto no puede ser negativo.'
            );
        }
    }
}
