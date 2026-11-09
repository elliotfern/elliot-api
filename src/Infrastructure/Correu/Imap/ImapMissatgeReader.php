<?php

declare(strict_types=1);

namespace App\Infrastructure\Correu\Imap;

use App\Domain\Correu\Entity\Missatge;
use App\Domain\Correu\ValueObject\AdrecaCorreu;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;
use App\Domain\Correu\ValueObject\Paginacio;
use DirectoryTree\ImapEngine\Address;
use DirectoryTree\ImapEngine\FolderInterface;
use DirectoryTree\ImapEngine\MailboxInterface;
use DirectoryTree\ImapEngine\MessageInterface;
use DirectoryTree\ImapEngine\Enums\ImapSortKey;

final readonly class ImapMissatgeReader
{
    public function __construct(
        private ImapMailboxFactory $mailboxFactory,
    ) {}

    /**
     * @return list<Missatge>
     */
    public function llistar(
        string $carpeta,
        Paginacio $paginacio,
    ): array {
        $mailbox = $this->mailboxFactory->create();

        try {
            $mailbox->connect();

            $folder = $this->obtenirCarpeta($mailbox, $carpeta);

            $status = $folder->status();
            $uidValidity = (int) ($status['UIDVALIDITY'] ?? 0);

            if ($uidValidity <= 0) {
                throw new \RuntimeException(
                    'No se ha podido obtener UIDVALIDITY de la carpeta.'
                );
            }

            $quantitat = $paginacio->offset + $paginacio->limit;

            $missatges = $folder->messages()
                ->leaveUnread()
                ->withHeaders()
                ->withFlags()
                ->withBodyStructure()
                ->withoutBody()
                ->limit($quantitat, 1)
                ->sortByDesc(ImapSortKey::Date)
                ->get();

            $resultat = [];

            foreach ($missatges as $missatge) {
                $resultat[] = $this->convertirMissatge(
                    $missatge,
                    $carpeta,
                    $uidValidity,
                );
            }

            usort(
                $resultat,
                static fn(Missatge $a, Missatge $b): int =>
                $b->data <=> $a->data,
            );

            return array_slice(
                $resultat,
                $paginacio->offset,
                $paginacio->limit,
            );
        } finally {
            $mailbox->disconnect();
        }
    }

    public function obtenir(
        string $carpeta,
        IdentificadorMissatge $id,
    ): ?Missatge {
        $mailbox = $this->mailboxFactory->create();

        try {
            $mailbox->connect();

            $folder = $this->obtenirCarpeta($mailbox, $carpeta);

            $status = $folder->status();
            $uidValidity = (int) ($status['UIDVALIDITY'] ?? 0);

            if ($uidValidity !== $id->uidValidity) {
                return null;
            }

            $missatge = $folder->messages()
                ->leaveUnread()
                ->withHeaders()
                ->withFlags()
                ->withBodyStructure()
                ->withBody()
                ->find($id->uid);

            if ($missatge === null) {
                return null;
            }

            return $this->convertirMissatge(
                $missatge,
                $carpeta,
                $uidValidity,
                incloureContingut: true,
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
            sprintf('No se ha encontrado la carpeta IMAP: %s', $ruta)
        );
    }

    private function convertirMissatge(
        MessageInterface $missatge,
        string $carpeta,
        int $uidValidity,
        bool $incloureContingut = false,
    ): Missatge {
        $remitent = $missatge->from();
        $data = $missatge->date();

        if ($remitent === null || $data === null) {
            throw new \UnexpectedValueException(
                sprintf(
                    'El mensaje UID %d no contiene remitente o fecha.',
                    $missatge->uid(),
                )
            );
        }

        return new Missatge(
            id: new IdentificadorMissatge(
                uid: $missatge->uid(),
                uidValidity: $uidValidity,
            ),
            carpeta: $carpeta,
            remitent: $this->convertirAdreca($remitent),
            destinataris: $this->convertirAdreces($missatge->to()),
            assumpte: $missatge->subject() ?? '',
            contingutText: $incloureContingut
                ? $missatge->text()
                : null,
            contingutHtml: $incloureContingut
                ? $missatge->html()
                : null,
            data: \DateTimeImmutable::createFromInterface($data),
            llegit: $missatge->isSeen(),
            destacat: $missatge->isFlagged(),
            copia: $this->convertirAdreces($missatge->cc()),
            copiaOculta: $this->convertirAdreces($missatge->bcc()),
            messageId: $missatge->messageId(),
            inReplyTo: $missatge->inReplyTo()[0] ?? null,
            referencies: $this->convertirReferencies($missatge),
            teAdjunts: $missatge->hasAttachments(),
        );
    }

    private function convertirAdreca(Address $adreca): AdrecaCorreu
    {
        return new AdrecaCorreu(
            email: $adreca->email(),
            nom: $adreca->name() !== '' ? $adreca->name() : null,
        );
    }

    /**
     * @return list<string>
     */
    private function convertirReferencies(
        MessageInterface $missatge,
    ): array {
        $header = $missatge->header('References');

        if ($header === null) {
            return [];
        }

        preg_match_all(
            '/<[^<>\s]+>/',
            $header->getDecodedValue(),
            $coincidencies,
        );

        return array_values(array_unique($coincidencies[0]));
    }

    /**
     * @param Address[] $adreces
     * @return list<AdrecaCorreu>
     */
    private function convertirAdreces(array $adreces): array
    {
        $resultat = [];

        foreach ($adreces as $adreca) {
            $email = trim($adreca->email());

            if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                continue;
            }

            $resultat[] = new AdrecaCorreu(
                email: $email,
                nom: $adreca->name() !== '' ? $adreca->name() : null,
            );
        }

        return $resultat;
    }
}
