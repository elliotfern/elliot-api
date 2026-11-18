<?php

declare(strict_types=1);

namespace App\Infrastructure\Correu\Imap;

use App\Domain\Correu\Entity\Carpeta;
use App\Domain\Correu\Entity\Missatge;
use App\Domain\Correu\Enum\TipusCarpeta;
use App\Domain\Correu\Repository\CorreuRepositoryInterface;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;
use App\Domain\Correu\ValueObject\Paginacio;
use App\Domain\Correu\ValueObject\ResultatLlistarMissatges;
use App\Domain\Correu\Exception\MissatgeJaEnPapereraException;
use App\Domain\Correu\ValueObject\ContingutAdjunt;

use DirectoryTree\ImapEngine\FolderInterface;
use DirectoryTree\ImapEngine\MailboxInterface;
use DirectoryTree\ImapEngine\Message;

final readonly class ImapCorreuRepository implements CorreuRepositoryInterface
{
    public function __construct(
        private ImapFolderReader $folderReader,
        private ImapMissatgeReader $missatgeReader,
        private ImapMailboxFactory $mailboxFactory,
        private ImapCarpetaResolver $carpetaResolver,
    ) {}

    /**
     * @return list<Carpeta>
     */
    public function llistarCarpetes(): array
    {
        return $this->folderReader->llistarCarpetes();
    }

    /**
     * @return ResultatLlistarMissatges
     */
    public function llistarMissatges(
        string $carpeta,
        Paginacio $paginacio,
    ): ResultatLlistarMissatges {
        return $this->missatgeReader->llistar(
            $carpeta,
            $paginacio,
        );
    }

    public function obtenirMissatge(
        string $carpeta,
        IdentificadorMissatge $id,
    ): ?Missatge {
        return $this->missatgeReader->obtenir(
            $carpeta,
            $id,
        );
    }

    public function marcarComLlegit(
        string $carpeta,
        IdentificadorMissatge $id,
        bool $llegit,
    ): void {
        $mailbox = $this->mailboxFactory->create();

        try {
            $mailbox->connect();

            $folder = $this->obtenirCarpetaImap($mailbox, $carpeta);

            $uidValidity = (int) ($folder->status()['UIDVALIDITY'] ?? 0);

            if ($uidValidity !== $id->uidValidity) {
                throw new \RuntimeException(
                    'El identificador del mensaje ha caducado.'
                );
            }

            $missatge = $folder->messages()
                ->withFlags()
                ->find($id->uid);

            if ($missatge === null) {
                throw new \RuntimeException(
                    'No se ha encontrado el mensaje.'
                );
            }

            if ($llegit) {
                $missatge->markRead();
            } else {
                $missatge->markUnread();
            }
        } finally {
            $mailbox->disconnect();
        }
    }

    public function marcarComDestacat(
        string $carpeta,
        IdentificadorMissatge $id,
        bool $destacat,
    ): void {
        $mailbox = $this->mailboxFactory->create();

        try {
            $mailbox->connect();

            $folder = $this->obtenirCarpetaImap($mailbox, $carpeta);

            $uidValidity = (int) ($folder->status()['UIDVALIDITY'] ?? 0);

            if ($uidValidity !== $id->uidValidity) {
                throw new \RuntimeException(
                    'El identificador del mensaje ha caducado.'
                );
            }

            $missatge = $folder->messages()
                ->withFlags()
                ->find($id->uid);

            if ($missatge === null) {
                throw new \RuntimeException(
                    'No se ha encontrado el mensaje.'
                );
            }

            if ($destacat) {
                $missatge->markFlagged();
            } else {
                $missatge->unmarkFlagged();
            }
        } finally {
            $mailbox->disconnect();
        }
    }

    private function obtenirCarpetaImap(
        MailboxInterface $mailbox,
        string $ruta,
    ): FolderInterface {
        foreach ($mailbox->folders()->get() as $folder) {
            if ($folder->path() === $ruta) {
                return $folder;
            }
        }

        throw new \RuntimeException(
            sprintf('No se ha encontrado la carpeta IMAP: %s', $ruta)
        );
    }

    public function obtenirAdjunt(
        string $carpeta,
        IdentificadorMissatge $id,
        string $identificadorAdjunt,
    ): ?ContingutAdjunt {
        return $this->missatgeReader->obtenirAdjunt(
            $carpeta,
            $id,
            $identificadorAdjunt,
        );
    }

    public function moureMissatge(
        string $carpetaOrigen,
        string $carpetaDesti,
        IdentificadorMissatge $id,
    ): IdentificadorMissatge {
        if ($carpetaOrigen === $carpetaDesti) {
            throw new \InvalidArgumentException(
                'La carpeta de origen y destino no pueden ser la misma.'
            );
        }

        $mailbox = $this->mailboxFactory->create();

        try {
            $mailbox->connect();

            throw new \RuntimeException(
                'CAPACIDADES IMAP: ' . implode(', ', $mailbox->capabilities())
            );

            $folderOrigen = $this->obtenirCarpetaImap(
                $mailbox,
                $carpetaOrigen,
            );

            $uidValidityOrigen = (int) (
                $folderOrigen->status()['UIDVALIDITY'] ?? 0
            );

            if ($uidValidityOrigen !== $id->uidValidity) {
                throw new \RuntimeException(
                    'El identificador del mensaje ha caducado.'
                );
            }

            $folderDesti = $this->obtenirCarpetaImap(
                $mailbox,
                $carpetaDesti,
            );

            $missatge = $folderOrigen->messages()
                ->withFlags()
                ->find($id->uid);

            if ($missatge === null) {
                throw new \RuntimeException(
                    'No se ha encontrado el mensaje.'
                );
            }

            if (!$missatge instanceof Message) {
                throw new \UnexpectedValueException(
                    'La implementación del mensaje IMAP no es compatible.'
                );
            }

            $nouUid = $missatge->move($folderDesti->path());

            if ($nouUid === null || $nouUid <= 0) {
                throw new \RuntimeException(
                    'No se ha podido obtener el nuevo UID del mensaje.'
                );
            }

            $uidValidityDesti = (int) (
                $folderDesti->status()['UIDVALIDITY'] ?? 0
            );

            if ($uidValidityDesti <= 0) {
                throw new \RuntimeException(
                    'No se ha podido obtener UIDVALIDITY de la carpeta destino.'
                );
            }

            return new IdentificadorMissatge(
                uid: $nouUid,
                uidValidity: $uidValidityDesti,
            );
        } finally {
            $mailbox->disconnect();
        }
    }

    public function eliminarMissatge(
        string $carpeta,
        IdentificadorMissatge $id,
    ): void {
        $mailbox = $this->mailboxFactory->create();

        try {
            $mailbox->connect();

            $folderOrigen = $this->obtenirCarpetaImap(
                $mailbox,
                $carpeta,
            );

            $uidValidity = (int) (
                $folderOrigen->status()['UIDVALIDITY'] ?? 0
            );

            if ($uidValidity !== $id->uidValidity) {
                throw new \RuntimeException(
                    'El identificador del mensaje ha caducado.'
                );
            }

            $folderPaperera = $this->carpetaResolver->obtenirCarpeta(
                $mailbox,
                TipusCarpeta::PAPELERA,
            );

            if ($folderOrigen->path() === $folderPaperera->path()) {
                throw new MissatgeJaEnPapereraException();
            }

            $missatge = $folderOrigen->messages()
                ->withFlags()
                ->find($id->uid);

            if ($missatge === null) {
                throw new \RuntimeException(
                    'No se ha encontrado el mensaje.'
                );
            }

            if (!$missatge instanceof Message) {
                throw new \UnexpectedValueException(
                    'La implementación del mensaje IMAP no es compatible.'
                );
            }

            $missatge->move($folderPaperera->path());
        } finally {
            $mailbox->disconnect();
        }
    }
}
