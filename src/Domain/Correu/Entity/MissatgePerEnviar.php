<?php

declare(strict_types=1);

namespace App\Domain\Correu\Entity;

use App\Domain\Correu\ValueObject\AdrecaCorreu;
use App\Domain\Correu\ValueObject\AdjuntPerEnviar;

final readonly class MissatgePerEnviar
{
    /**
     * @param list<AdrecaCorreu> $destinataris
     * @param list<AdrecaCorreu> $copia
     * @param list<AdrecaCorreu> $copiaOculta
     * @param list<string> $referencies
     * @param list<AdjuntPerEnviar> $adjunts
     */
    public function __construct(
        public array $destinataris,
        public string $assumpte,
        public ?string $contingutText,
        public ?string $contingutHtml,
        public array $copia = [],
        public array $copiaOculta = [],
        public ?string $inReplyTo = null,
        public array $referencies = [],
        public ?string $contingutCitatText = null,
        public ?string $contingutCitatHtml = null,
        public array $adjunts = [],
    ) {
        if ($this->destinataris === []) {
            throw new \InvalidArgumentException(
                'El mensaje debe tener al menos un destinatario.'
            );
        }

        if (
            $this->contingutText === null
            && $this->contingutHtml === null
        ) {
            throw new \InvalidArgumentException(
                'El mensaje debe tener contenido de texto o HTML.'
            );
        }

        if (
            $this->inReplyTo !== null
            && !$this->esIdentificadorMissatgeValid($this->inReplyTo)
        ) {
            throw new \InvalidArgumentException(
                'El identificador del mensaje original no es válido.'
            );
        }

        foreach ($this->referencies as $referencia) {
            if (!$this->esIdentificadorMissatgeValid($referencia)) {
                throw new \InvalidArgumentException(
                    'Una referencia del mensaje no es válida.'
                );
            }
        }
    }

    private function esIdentificadorMissatgeValid(
        string $identificador
    ): bool {
        return preg_match(
            '/^(?:<[^<>\s]+>|[^<>\s]+)$/D',
            $identificador,
        ) === 1;
    }
}
