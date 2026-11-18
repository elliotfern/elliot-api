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
        bool $inline = false,
    ): ?ContingutAdjunt {
        return $this->missatgeReader->obtenirAdjunt(
            $carpeta,
            $id,
            $identificadorAdjunt,
            $inline,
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

            $folderOrigen = $this->obtenirCarpetaImap(
                $mailbox,
                $carpetaOrigen
            );

            $folderDesti = $this->obtenirCarpetaImap(
                $mailbox,
                $carpetaDesti
            );

            // Comprobar que UIDVALIDITY de origen sigue siendo válido.
            $uidValidityOrigen = (int) (
                $folderOrigen->status()['UIDVALIDITY'] ?? 0
            );

            if ($uidValidityOrigen !== $id->uidValidity) {
                throw new \RuntimeException(
                    'El identificador del mensaje ha caducado. '
                        . 'La carpeta de origen ha cambiado.'
                );
            }

            // Buscar el mensaje por UID.
            $missatge = $folderOrigen
                ->messages()
                ->withFlags()
                ->find($id->uid);

            if (!$missatge instanceof Message) {
                throw new \RuntimeException(
                    'No se ha encontrado el mensaje que se desea mover.'
                );
            }

            // Guardar el Message-ID antes de mover el mensaje.
            $messageId = $missatge->messageId(fetch: true);

            // Ejecutar MOVE una única vez.
            $nouUid = $missatge->move($folderDesti->path());

            /*
         * Algunos servidores IMAP devuelven COPYUID
         * en una respuesta intermedia.
         *
         * En ese caso, ImapEngine puede devolver null
         * aunque la operación MOVE haya sido aceptada.
         *
         * Recuperamos el UID buscando el Message-ID
         * en la carpeta de destino.
         */
            if ($nouUid === null) {
                if ($messageId === null || trim($messageId) === '') {
                    throw new \RuntimeException(
                        'No se ha podido recuperar el nuevo UID del mensaje: '
                            . 'el mensaje no contiene un Message-ID válido.'
                    );
                }

                /** @var \DirectoryTree\ImapEngine\MessageQuery $consulta */
                $consulta = $folderDesti->messages();

                $consulta->messageId($messageId);

                $coincidencies = $consulta
                    ->withHeaders()
                    ->get();

                if ($coincidencies->count() !== 1) {
                    throw new \RuntimeException(
                        'No se ha podido determinar un UID único '
                            . 'para el mensaje en la carpeta de destino.'
                    );
                }

                $missatgeDesti = $coincidencies->first();

                if (!$missatgeDesti instanceof Message) {
                    throw new \RuntimeException(
                        'No se ha podido recuperar el mensaje '
                            . 'en la carpeta de destino.'
                    );
                }

                $nouUid = $missatgeDesti->uid();
            }

            if ($nouUid <= 0) {
                throw new \RuntimeException(
                    'No se ha podido obtener un UID válido '
                        . 'para el mensaje en la carpeta de destino.'
                );
            }

            // Obtener el UIDVALIDITY de la carpeta de destino.
            $uidValidityDesti = (int) (
                $folderDesti->status()['UIDVALIDITY'] ?? 0
            );

            if ($uidValidityDesti <= 0) {
                throw new \RuntimeException(
                    'No se ha podido obtener el UIDVALIDITY '
                        . 'de la carpeta de destino.'
                );
            }

            return new IdentificadorMissatge(
                uid: $nouUid,
                uidValidity: $uidValidityDesti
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


    public function eliminarMissatgeDefinitivament(
        string $carpeta,
        IdentificadorMissatge $id,
    ): void {
        $mailbox = $this->mailboxFactory->create(
            withUidExpunge: true,
        );

        try {
            $mailbox->connect();

            // UID EXPUNGE requiere que el servidor anuncie UIDPLUS.
            if (!in_array('UIDPLUS', $mailbox->capabilities(), true)) {
                throw new \RuntimeException(
                    'El servidor IMAP no permite el borrado definitivo '
                        . 'individual de mensajes (falta UIDPLUS).'
                );
            }

            $folderOrigen = $this->obtenirCarpetaImap(
                $mailbox,
                $carpeta,
            );

            $folderPaperera = $this->carpetaResolver->obtenirCarpeta(
                $mailbox,
                TipusCarpeta::PAPELERA,
            );

            if ($folderOrigen->path() !== $folderPaperera->path()) {
                throw new \InvalidArgumentException(
                    'Solo se pueden eliminar definitivamente mensajes '
                        . 'que estén en la papelera.'
                );
            }

            $uidValidity = (int) (
                $folderOrigen->status()['UIDVALIDITY'] ?? 0
            );

            if ($uidValidity !== $id->uidValidity) {
                throw new \RuntimeException(
                    'El identificador del mensaje ha caducado.'
                );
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

            // Marca únicamente este mensaje como \Deleted.
            $missatge->markDeleted();

            // Elimina únicamente el UID seleccionado.
            $connection = $mailbox->connection();

            if (!$connection instanceof UidExpungeConnection) {
                throw new \LogicException(
                    'La conexión IMAP no admite UID EXPUNGE.'
                );
            }

            $connection->uidExpunge($id->uid);
        } finally {
            $mailbox->disconnect();
        }
    }
}
