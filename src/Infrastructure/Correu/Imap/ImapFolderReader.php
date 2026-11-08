<?php

declare(strict_types=1);

namespace App\Infrastructure\Correu\Imap;

use App\Domain\Correu\Entity\Carpeta;
use App\Domain\Correu\Enum\TipusCarpeta;

final readonly class ImapFolderReader
{
    public function __construct(
        private ImapMailboxFactory $mailboxFactory,
    ) {}

    /**
     * @return list<Carpeta>
     */
    public function llistarCarpetes(): array
    {
        $mailbox = $this->mailboxFactory->create();

        try {
            $mailbox->connect();

            $folders = $mailbox->folders()->get();

            $carpetes = [];

            foreach ($folders as $folder) {
                $status = $folder->status();

                $ruta = $folder->path();
                $nom = $folder->name();

                $parts = explode('.', $ruta);
                array_pop($parts);

                $rutaPare = $parts !== [] ? implode('.', $parts) : null;

                $carpetes[] = new Carpeta(
                    nom: $nom,
                    ruta: $ruta,
                    rutaPare: $rutaPare,
                    nomVisual: $this->determinarNomVisual(
                        $nom,
                        $this->determinarTipus($folder->flags(), $nom),
                    ),
                    tipus: $this->determinarTipus($folder->flags(), $nom),
                    totalMissatges: (int) ($status['MESSAGES'] ?? 0),
                    missatgesNoLlegits: (int) ($status['UNSEEN'] ?? 0),
                );
            }

            usort(
                $carpetes,
                static function (Carpeta $a, Carpeta $b): int {
                    $prioritat = [
                        TipusCarpeta::ENTRADA->value => 0,
                        TipusCarpeta::BORRADORES->value => 1,
                        TipusCarpeta::ENVIADOS->value => 2,
                        TipusCarpeta::PAPELERA->value => 3,
                        TipusCarpeta::SPAM->value => 4,
                        TipusCarpeta::ARCHIVO->value => 5,
                        TipusCarpeta::OTROS->value => 6,
                    ];

                    $ordreA = $prioritat[$a->tipus->value] ?? 6;
                    $ordreB = $prioritat[$b->tipus->value] ?? 6;

                    if ($ordreA !== $ordreB) {
                        return $ordreA <=> $ordreB;
                    }

                    return strnatcasecmp($a->nom, $b->nom);
                },
            );

            return $carpetes;
        } finally {
            $mailbox->disconnect();
        }
    }

    private function determinarTipus(array $flags, string $nom): TipusCarpeta
    {
        foreach ($flags as $flag) {
            $tipus = match (strtolower($flag)) {
                '\\inbox' => TipusCarpeta::ENTRADA,
                '\\sent' => TipusCarpeta::ENVIADOS,
                '\\drafts' => TipusCarpeta::BORRADORES,
                '\\trash' => TipusCarpeta::PAPELERA,
                '\\junk' => TipusCarpeta::SPAM,
                '\\archive' => TipusCarpeta::ARCHIVO,
                default => null,
            };

            if ($tipus !== null) {
                return $tipus;
            }
        }

        // Compatibilidad con servidores que no proporcionan atributos especiales.
        return match (strtolower($nom)) {
            'inbox' => TipusCarpeta::ENTRADA,
            'sent', 'sent items', 'sent messages' => TipusCarpeta::ENVIADOS,
            'drafts' => TipusCarpeta::BORRADORES,
            'trash', 'deleted items' => TipusCarpeta::PAPELERA,
            'junk', 'spam' => TipusCarpeta::SPAM,
            'archive', 'archives' => TipusCarpeta::ARCHIVO,
            default => TipusCarpeta::OTROS,
        };
    }

    private function determinarNomVisual(
        string $nom,
        TipusCarpeta $tipus,
    ): string {
        return match ($tipus) {
            TipusCarpeta::ENTRADA => "Safata d'entrada",
            TipusCarpeta::BORRADORES => 'Esborranys',
            TipusCarpeta::ENVIADOS => 'Enviats',
            TipusCarpeta::PAPELERA => 'Paperera',
            TipusCarpeta::SPAM => 'Correu brossa',
            TipusCarpeta::ARCHIVO => 'Arxiu',
            default => $nom,
        };
    }
}
