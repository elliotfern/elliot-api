<?php

declare(strict_types=1);

namespace App\Application\Pais\Exception;

final class PaisNoTrobatException extends \RuntimeException
{
    public static function ambId(string $id): self
    {
        return new self(
            sprintf('No se ha encontrado el país con ID %s.', $id)
        );
    }
}
