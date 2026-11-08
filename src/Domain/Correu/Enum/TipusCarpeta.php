<?php

declare(strict_types=1);

namespace App\Domain\Correu\Enum;

enum TipusCarpeta: string
{
    case ENTRADA = 'inbox';
    case ENVIADOS = 'sent';
    case BORRADORES = 'drafts';
    case PAPELERA = 'trash';
    case SPAM = 'junk';
    case ARCHIVO = 'archive';
    case OTROS = 'other';
}
