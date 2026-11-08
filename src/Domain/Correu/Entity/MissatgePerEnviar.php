<?php

declare(strict_types=1);

namespace App\Domain\Correu\Entity;

use App\Domain\Correu\ValueObject\AdrecaCorreu;

final readonly class MissatgePerEnviar
{
    /**
     * @param list<AdrecaCorreu> $destinataris
     * @param list<AdrecaCorreu> $copia
     * @param list<AdrecaCorreu> $copiaOculta
     */
    public function __construct(
        public array $destinataris,
        public string $assumpte,
        public ?string $contingutText,
        public ?string $contingutHtml,
        public array $copia = [],
        public array $copiaOculta = [],
    ) {
        if ($this->destinataris === []) {
            throw new \InvalidArgumentException(
                'El mensaje debe tener al menos un destinatario.'
            );
        }

        foreach (
            [
                'destinataris' => $this->destinataris,
                'copia' => $this->copia,
                'copiaOculta' => $this->copiaOculta,
            ] as $camp => $adreces
        ) {
            foreach ($adreces as $adreca) {
                if (!$adreca instanceof AdrecaCorreu) {
                    throw new \InvalidArgumentException(
                        sprintf('El campo %s contiene una dirección no válida.', $camp)
                    );
                }
            }
        }

        if ($this->contingutText === null && $this->contingutHtml === null) {
            throw new \InvalidArgumentException(
                'El mensaje debe tener contenido de texto o HTML.'
            );
        }
    }
}
