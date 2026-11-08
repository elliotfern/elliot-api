<?php

declare(strict_types=1);

namespace App\Application\Correu\UseCase;

use App\Domain\Correu\Entity\MissatgePerEnviar;
use App\Domain\Correu\Service\EnviadorCorreuInterface;

final readonly class EnviarMissatgeUseCase
{
    public function __construct(
        private EnviadorCorreuInterface $enviadorCorreu,
    ) {}

    public function execute(MissatgePerEnviar $missatge): void
    {
        $this->enviadorCorreu->enviar($missatge);
    }
}
