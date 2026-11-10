<?php

declare(strict_types=1);

namespace App\Infrastructure\Correu\Imap;

use App\Domain\Correu\Entity\Carpeta;
use App\Domain\Correu\Enum\TipusCarpeta;

final readonly class ImapFolderReader
{
    public function __construct(
        private ImapMailboxFactory $mailboxFactory,
        private ImapCarpetaResolver $carpetaResolver,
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

                $tipus = $this->carpetaResolver->determinarTipus(
                    $folder->flags(),
                    $nom,
                    $ruta,
                );

                $parts = explode('.', $ruta);
                array_pop($parts);

                $rutaPare = $parts !== []
                    ? implode('.', $parts)
                    : null;

                $carpetes[] = new Carpeta(
                    nom: $nom,
                    ruta: $ruta,
                    rutaPare: $rutaPare,
                    nomVisual: $this->determinarNomVisual(
                        $nom,
                        $tipus,
                    ),
                    tipus: $tipus,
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
