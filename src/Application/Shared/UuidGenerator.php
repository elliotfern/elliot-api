<?php

declare(strict_types=1);

namespace App\Application\Shared;

interface UuidGenerator
{
    /**
     * Genera un UUID en formato binario de 16 bytes.
     */
    public function generateBinary(): string;
}
