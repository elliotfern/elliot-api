<?php

declare(strict_types=1);

namespace App\Domain\Correu\Entity;

use App\Domain\Correu\ValueObject\AdrecaCorreu;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;

final readonly class Esborrany
{
    /**
     * @param list<AdrecaCorreu> $destinataris
     * @param list<AdrecaCorreu> $copia
     * @param list<AdrecaCorreu> $copiaOculta
     */
    public function __construct(
        public ?IdentificadorMissatge $id,
        public array $destinataris,
        public string $assumpte,
        public ?string $contingutText,
        public ?string $contingutHtml,
        public array $copia = [],
        public array $copiaOculta = [],
    ) {}
}
