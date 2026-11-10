<?php

declare(strict_types=1);

namespace App\Infrastructure\Correu\Imap;

use App\Domain\Correu\Entity\Esborrany;
use App\Domain\Correu\Enum\TipusCarpeta;
use App\Domain\Correu\Repository\EsborranyRepositoryInterface;
use App\Domain\Correu\ValueObject\AdrecaCorreu;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;
use DirectoryTree\ImapEngine\DraftMessage;
use DirectoryTree\ImapEngine\Message;
use DirectoryTree\ImapEngine\MessageInterface;
use Symfony\Component\Mime\Address;

final readonly class ImapEsborranyRepository implements EsborranyRepositoryInterface
{
    public function __construct(
        private ImapMailboxFactory $mailboxFactory,
        private ImapConfigFactory $configFactory,
        private ImapCarpetaResolver $carpetaResolver,
    ) {}

    public function guardar(Esborrany $esborrany): IdentificadorMissatge
    {
        $mailbox = $this->mailboxFactory->create();

        try {
            $mailbox->connect();

            $folder = $this->carpetaResolver->obtenirCarpeta(
                $mailbox,
                TipusCarpeta::BORRADORES,
            );

            $uidValidityAnterior = (int) (
                $folder->status()['UIDVALIDITY'] ?? 0
            );

            if ($uidValidityAnterior <= 0) {
                throw new \RuntimeException(
                    'No se ha podido obtener el UIDVALIDITY de borradores.'
                );
            }

            if (
                $esborrany->id !== null
                && $esborrany->id->uidValidity !== $uidValidityAnterior
            ) {
                throw new \RuntimeException(
                    'El identificador del borrador ha caducado.'
                );
            }

            $adreces = static fn(array $destinataris): array => array_map(
                static fn(AdrecaCorreu $adreca): Address => new Address(
                    $adreca->email,
                    $adreca->nom ?? '',
                ),
                $destinataris,
            );

            $contingutText = $esborrany->contingutText;
            $contingutHtml = $esborrany->contingutHtml;

            // Symfony necesita al menos una parte MIME para generar el mensaje.
            // Permitimos guardar borradores sin asunto ni contenido.
            if (
                ($contingutText === null || trim($contingutText) === '')
                && ($contingutHtml === null || trim($contingutHtml) === '')
            ) {
                $contingutHtml = '<p></p>';
            }

            $draft = new DraftMessage(
                from: $this->configFactory->create()->username,
                to: $adreces($esborrany->destinataris),
                cc: $adreces($esborrany->copia),
                bcc: $adreces($esborrany->copiaOculta),
                subject: $esborrany->assumpte,
                text: $contingutText,
                html: $contingutHtml,
            );

            $uid = $folder->messages()->append(
                (string) $draft,
                ['\Draft'],
            );

            if ($esborrany->id !== null) {
                $anterior = $folder->messages()
                    ->withFlags()
                    ->find($esborrany->id->uid);

                if ($anterior instanceof Message) {
                    $anterior->delete(expunge: true);
                }
            }

            return new IdentificadorMissatge(
                $uid,
                $uidValidityAnterior,
            );
        } finally {
            $mailbox->disconnect();
        }
    }

    /**
     * @return list<Esborrany>
     */
    public function llistar(): array
    {
        $mailbox = $this->mailboxFactory->create();

        try {
            $mailbox->connect();

            $folder = $this->carpetaResolver->obtenirCarpeta(
                $mailbox,
                TipusCarpeta::BORRADORES,
            );

            $missatges = $folder->messages()
                ->leaveUnread()
                ->withHeaders()
                ->withFlags()
                ->withBody()
                ->get();

            $esborranys = [];

            $uidValidity = (int) (
                $folder->status()['UIDVALIDITY'] ?? 0
            );

            foreach ($missatges as $missatge) {
                $esborranys[] = $this->convertirEsborrany(
                    $missatge,
                    $uidValidity,
                );
            }

            return $esborranys;
        } finally {
            $mailbox->disconnect();
        }
    }

    public function obtenir(IdentificadorMissatge $id): ?Esborrany
    {
        $mailbox = $this->mailboxFactory->create();

        try {
            $mailbox->connect();

            $folder = $this->carpetaResolver->obtenirCarpeta(
                $mailbox,
                TipusCarpeta::BORRADORES,
            );

            $uidValidity = (int) (
                $folder->status()['UIDVALIDITY'] ?? 0
            );

            if ($uidValidity !== $id->uidValidity) {
                return null;
            }

            $missatge = $folder->messages()
                ->leaveUnread()
                ->withHeaders()
                ->withFlags()
                ->withBody()
                ->find($id->uid);

            return $missatge !== null
                ? $this->convertirEsborrany($missatge, $uidValidity)
                : null;
        } finally {
            $mailbox->disconnect();
        }
    }

    public function eliminar(IdentificadorMissatge $id): void
    {
        $mailbox = $this->mailboxFactory->create();

        try {
            $mailbox->connect();

            $folder = $this->carpetaResolver->obtenirCarpeta(
                $mailbox,
                TipusCarpeta::BORRADORES,
            );

            $uidValidity = (int) (
                $folder->status()['UIDVALIDITY'] ?? 0
            );

            if ($uidValidity !== $id->uidValidity) {
                throw new \RuntimeException(
                    'El identificador del borrador ha caducado.'
                );
            }

            $missatge = $folder->messages()
                ->withFlags()
                ->find($id->uid);

            if (!$missatge instanceof Message) {
                throw new \RuntimeException(
                    'No se ha encontrado el borrador.'
                );
            }

            $missatge->delete(expunge: true);
        } finally {
            $mailbox->disconnect();
        }
    }

    private function convertirEsborrany(
        MessageInterface $missatge,
        int $uidValidity,
    ): Esborrany {
        $convertirAdreces = static fn(array $adreces): array => array_map(
            static fn($adreca): AdrecaCorreu => new AdrecaCorreu(
                $adreca->email(),
                $adreca->name() !== '' ? $adreca->name() : null,
            ),
            $adreces,
        );

        return new Esborrany(
            id: new IdentificadorMissatge(
                uid: $missatge->uid(),
                uidValidity: $uidValidity,
            ),
            destinataris: $convertirAdreces($missatge->to()),
            assumpte: $missatge->subject() ?? '',
            contingutText: $missatge->text(),
            contingutHtml: $missatge->html(),
            copia: $convertirAdreces($missatge->cc()),
            copiaOculta: $convertirAdreces($missatge->bcc()),
        );
    }
}
