<?php

declare(strict_types=1);

namespace App\Domain\Correu\Entity;

use App\Domain\Correu\Enum\TipusCarpeta;

final readonly class Carpeta
{
    public function __construct(
        public string $nom,
        public string $ruta,
        public ?string $rutaPare,
        public string $nomVisual,
        public TipusCarpeta $tipus,
        public int $totalMissatges,
        public int $missatgesNoLlegits,
    ) {
        if (trim($this->nom) === '') {
            throw new \InvalidArgumentException(
                'El nombre de la carpeta no puede estar vacío.'
            );
        }

        if (trim($this->ruta) === '') {
            throw new \InvalidArgumentException(
                'La ruta de la carpeta no puede estar vacía.'
            );
        }

        if (trim($this->nomVisual) === '') {
            throw new \InvalidArgumentException(
                'El nombre visual de la carpeta no puede estar vacío.'
            );
        }

        if ($this->rutaPare !== null && trim($this->rutaPare) === '') {
            throw new \InvalidArgumentException(
                'La ruta de la carpeta padre no puede estar vacía.'
            );
        }

        if ($this->totalMissatges < 0 || $this->missatgesNoLlegits < 0) {
            throw new \InvalidArgumentException(
                'El número de mensajes no puede ser negativo.'
            );
        }

        if ($this->missatgesNoLlegits > $this->totalMissatges) {
            throw new \InvalidArgumentException(
                'Los mensajes no leídos no pueden superar el total.'
            );
        }
    }
}
