<?php

declare(strict_types=1);

namespace App\Infrastructure\Correu\Imap;

use DirectoryTree\ImapEngine\Enums\ImapFlag;
use DirectoryTree\ImapEngine\FolderInterface;
use DirectoryTree\ImapEngine\MailboxInterface;

final readonly class ImapMissatgeWriter
{
    public function __construct(
        private ImapMailboxFactory $mailboxFactory,
    ) {}

    /**
     * Guarda un missatge MIME en una carpeta IMAP.
     *
     * @param list<ImapFlag|string> $flags
     */
    public function guardar(
        string $carpeta,
        string $missatgeMime,
        array $flags = [],
    ): void {
        if (trim($carpeta) === '') {
            throw new \InvalidArgumentException(
                'La carpeta IMAP no puede estar vacía.'
            );
        }

        if ($missatgeMime === '') {
            throw new \InvalidArgumentException(
                'El mensaje MIME no puede estar vacío.'
            );
        }

        $mailbox = $this->mailboxFactory->create();

        try {
            $mailbox->connect();

            $folder = $this->obtenirCarpeta(
                $mailbox,
                $carpeta,
            );

            $folder->messages()->append(
                $missatgeMime,
                $flags,
            );
        } finally {
            $mailbox->disconnect();
        }
    }

    private function obtenirCarpeta(
        MailboxInterface $mailbox,
        string $ruta,
    ): FolderInterface {
        foreach ($mailbox->folders()->get() as $folder) {
            if ($folder->path() === $ruta) {
                return $folder;
            }
        }

        throw new \RuntimeException(
            sprintf(
                'No se ha encontrado la carpeta IMAP: %s',
                $ruta
            )
        );
    }
}
