<?php

declare(strict_types=1);

namespace Application\Exception;

use RuntimeException;

class NotFoundException extends RuntimeException
{
    public function __construct(string $message = 'Resource not found.')
    {
        parent::__construct($message);
    }
}
