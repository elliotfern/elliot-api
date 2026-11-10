<?php

declare(strict_types=1);

namespace App\Infrastructure\Correu\Imap;

use App\Domain\Correu\Enum\TipusCarpeta;
use DirectoryTree\ImapEngine\Enums\ImapFlag;

final readonly class ImapMissatgeWriter
{
    public function __construct(
        private ImapMailboxFactory $mailboxFactory,
        private ImapCarpetaResolver $carpetaResolver,
    ) {}

    /**
     * Guarda un missatge MIME en una carpeta IMAP.
     *
     * @param list<ImapFlag|string> $flags
     */
    public function guardar(
        TipusCarpeta $tipusCarpeta,
        string $missatgeMime,
        array $flags = [],
    ): void {
        if ($missatgeMime === '') {
            throw new \InvalidArgumentException(
                'El mensaje MIME no puede estar vacío.'
            );
        }

        $mailbox = $this->mailboxFactory->create();

        try {
            $mailbox->connect();

            $folder = $this->carpetaResolver->obtenirCarpeta(
                $mailbox,
                $tipusCarpeta,
            );

            $folder->messages()->append(
                $missatgeMime,
                $flags,
            );
        } finally {
            $mailbox->disconnect();
        }
    }
}
