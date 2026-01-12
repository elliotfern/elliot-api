<?php

declare(strict_types=1);

namespace Application\Exception;

final class PaisNotFoundException extends NotFoundException
{
    public function __construct(string $id)
    {
        parent::__construct("País no trobat (id: {$id}).");
    }
}
