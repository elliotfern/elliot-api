<?php

declare(strict_types=1);

namespace App\Infrastructure\Correu\Imap;

use App\Domain\Correu\Entity\Missatge;
use App\Domain\Correu\ValueObject\AdrecaCorreu;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;
use App\Domain\Correu\ValueObject\Paginacio;
use App\Domain\Correu\ValueObject\ResultatLlistarMissatges;
use App\Domain\Correu\ValueObject\ContingutAdjunt;
use App\Domain\Correu\ValueObject\AdjuntMissatge;

use DirectoryTree\ImapEngine\Address;
use DirectoryTree\ImapEngine\FolderInterface;
use DirectoryTree\ImapEngine\MailboxInterface;
use DirectoryTree\ImapEngine\MessageInterface;
use DirectoryTree\ImapEngine\Enums\ImapSortKey;
use DirectoryTree\ImapEngine\BodyStructurePart;
use DirectoryTree\ImapEngine\Support\BodyPartDecoder;

final readonly class ImapMissatgeReader
{
    public function __construct(
        private ImapMailboxFactory $mailboxFactory,
    ) {}

    /**
     * @return list<Missatge>
     */


    /**
     * @return ResultatLlistarMissatges
     */
    public function llistar(
        string $carpeta,
        Paginacio $paginacio,
    ): ResultatLlistarMissatges {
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

            $quantitat = $paginacio->offset + $paginacio->limit + 1;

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

            $missatgesPagina = array_slice(
                $resultat,
                $paginacio->offset,
                $paginacio->limit,
            );

            $teMes = count($resultat) > (
                $paginacio->offset + $paginacio->limit
            );

            return new ResultatLlistarMissatges(
                missatges: $missatgesPagina,
                teMes: $teMes,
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


    public function obtenirAdjunt(
        string $carpeta,
        IdentificadorMissatge $id,
        string $identificadorAdjunt,
        bool $inline = false,
    ): ?ContingutAdjunt {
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
                ->withBodyStructure()
                ->find($id->uid);

            if ($missatge === null) {
                return null;
            }

            $estructura = $missatge->bodyStructure();

            if ($estructura === null) {
                return null;
            }

            $partSeleccionada = null;

            $parts = $inline
                ? $estructura->flatten()
                : $estructura->attachments();

            foreach ($parts as $part) {
                if (
                    !$part instanceof BodyStructurePart
                    || $part->partNumber() !== $identificadorAdjunt
                ) {
                    continue;
                }

                if ($inline && !$this->esRecursInline($part)) {
                    return null;
                }

                if (!$inline && $this->esRecursInline($part)) {
                    return null;
                }

                $partSeleccionada = $part;
                break;
            }

            if ($partSeleccionada === null) {
                return null;
            }

            $contingutBrut = $missatge->bodyPart(
                $partSeleccionada->partNumber(),
                peek: true,
            );

            if ($contingutBrut === null) {
                return null;
            }

            $contingut = BodyPartDecoder::binary(
                $partSeleccionada,
                $contingutBrut,
            ) ?? '';

            $nomFitxer = $partSeleccionada->filename();

            return new ContingutAdjunt(
                contingut: $contingut,
                nomFitxer: $nomFitxer !== null && trim($nomFitxer) !== ''
                    ? $nomFitxer
                    : ($inline ? 'imagen-inline' : 'adjunto'),
                tipusMime: $partSeleccionada->contentType(),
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

        $adjunts = $this->convertirAdjunts($missatge);

        $recursosInline = $incloureContingut
            ? $this->convertirRecursosInline($missatge)
            : [];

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
            teAdjunts: $adjunts !== [],
            adjunts: $adjunts,
            recursosInline: $recursosInline,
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

    /**
     * @return list<AdjuntMissatge>
     */
    private function convertirAdjunts(
        MessageInterface $missatge,
    ): array {
        $estructura = $missatge->bodyStructure();

        if ($estructura === null) {
            return [];
        }

        $adjunts = [];

        foreach ($estructura->attachments() as $part) {
            if (
                !$part instanceof BodyStructurePart
                || $this->esRecursInline($part)
            ) {
                continue;
            }

            $nomFitxer = $part->filename();

            $adjunts[] = new AdjuntMissatge(
                identificador: $part->partNumber(),
                nomFitxer: $nomFitxer !== null && trim($nomFitxer) !== ''
                    ? $nomFitxer
                    : 'adjunto',
                tipusMime: $part->contentType(),
                mida: $part->size(),
                contentId: $part->id(),
            );
        }

        return $adjunts;
    }


    /**
     * Obtiene las imágenes incrustadas mediante Content-ID.
     *
     * @return list<AdjuntMissatge>
     */
    private function convertirRecursosInline(
        MessageInterface $missatge,
    ): array {
        $estructura = $missatge->bodyStructure();

        if ($estructura === null) {
            return [];
        }

        $recursos = [];

        foreach ($estructura->flatten() as $part) {
            if (
                !$part instanceof BodyStructurePart
                || !$this->esRecursInline($part)
            ) {
                continue;
            }

            $nomFitxer = $part->filename();

            $recursos[] = new AdjuntMissatge(
                identificador: $part->partNumber(),
                nomFitxer: $nomFitxer !== null && trim($nomFitxer) !== ''
                    ? $nomFitxer
                    : 'imagen-inline',
                tipusMime: $part->contentType(),
                mida: $part->size(),
                contentId: $part->id(),
            );
        }

        return $recursos;
    }

    /**
     * Determina si una parte MIME es una imagen identificada mediante CID.
     */
    private function esRecursInline(
        BodyStructurePart $part,
    ): bool {
        $contentId = $part->id();

        return str_starts_with(
            strtolower(trim($part->contentType())),
            'image/',
        ) && $contentId !== null && trim($contentId) !== '';
    }
}
