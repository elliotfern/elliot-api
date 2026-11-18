<?php

declare(strict_types=1);

namespace App\Domain\Correu\Entity;

use App\Domain\Correu\ValueObject\AdjuntMissatge;
use App\Domain\Correu\ValueObject\AdrecaCorreu;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;

final readonly class Missatge
{
    /**
     * @param list<AdrecaCorreu> $destinataris
     * @param list<AdrecaCorreu> $copia
     * @param list<AdrecaCorreu> $copiaOculta
     * @param list<AdjuntMissatge> $adjunts
     * @param list<AdjuntMissatge> $recursosInline
     */
    public function __construct(
        public IdentificadorMissatge $id,
        public string $carpeta,
        public AdrecaCorreu $remitent,
        public array $destinataris,
        public string $assumpte,
        public ?string $contingutText,
        public ?string $contingutHtml,
        public \DateTimeImmutable $data,
        public bool $llegit,
        public bool $destacat,
        public array $copia = [],
        public array $copiaOculta = [],
        public ?string $messageId = null,
        public ?string $inReplyTo = null,
        public array $referencies = [],
        public bool $teAdjunts = false,
        public array $adjunts = [],
        public array $recursosInline = [],
    ) {
        if (trim($this->carpeta) === '') {
            throw new \InvalidArgumentException(
                'La carpeta del mensaje no puede estar vacía.'
            );
        }

        foreach (
            [
                'adjunts' => $this->adjunts,
                'recursosInline' => $this->recursosInline,
            ] as $camp => $elements
        ) {
            foreach ($elements as $element) {
                if (!$element instanceof AdjuntMissatge) {
                    throw new \InvalidArgumentException(
                        sprintf(
                            'La colección %s contiene un elemento no válido.',
                            $camp
                        )
                    );
                }
            }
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
                        sprintf(
                            'El camp %s conté una adreça no vàlida.',
                            $camp
                        )
                    );
                }
            }
        }
    }
}
