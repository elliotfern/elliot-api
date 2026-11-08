<?php

declare(strict_types=1);

namespace App\Domain\Correu\Service;

use App\Domain\Correu\Entity\MissatgePerEnviar;

interface EnviadorCorreuInterface
{
    public function enviar(MissatgePerEnviar $missatge): void;
}
