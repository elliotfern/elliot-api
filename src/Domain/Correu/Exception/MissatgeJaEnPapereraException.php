<?php

declare(strict_types=1);

namespace App\Domain\Correu\Exception;

final class MissatgeJaEnPapereraException extends \RuntimeException
{
    public function __construct()
    {
        parent::__construct(
            'El mensaje ya se encuentra en la papelera.'
        );
    }
}
