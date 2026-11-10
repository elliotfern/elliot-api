<?php

declare(strict_types=1);

namespace App\Infrastructure\Correu\Imap;

use App\Domain\Correu\Enum\TipusCarpeta;
use DirectoryTree\ImapEngine\FolderInterface;
use DirectoryTree\ImapEngine\MailboxInterface;

final readonly class ImapCarpetaResolver
{
    /**
     * @param array<string, string> $rutesConfigurades
     */
    public function __construct(
        private array $rutesConfigurades = [],
    ) {}

    /**
     * Determina el tipus funcional d'una carpeta IMAP.
     *
     * Ordre de prioritat:
     * 1. Atributs especials IMAP.
     * 2. Ruta configurada.
     * 3. Nom de la carpeta.
     */
    public function determinarTipus(
        array $flags,
        string $nom,
        string $ruta,
    ): TipusCarpeta {
        $tipus = $this->determinarPerAtributs($flags);

        if ($tipus !== null) {
            return $tipus;
        }

        foreach ($this->rutesConfigurades as $tipusConfigurat => $rutaConfigurada) {
            if (
                $rutaConfigurada !== ''
                && strcasecmp($ruta, $rutaConfigurada) === 0
            ) {
                $tipus = $this->convertirTipus($tipusConfigurat);

                if ($tipus !== null) {
                    return $tipus;
                }
            }
        }

        return $this->determinarPerNom($nom);
    }

    /**
     * Recupera una carpeta IMAP a partir del seu tipus funcional.
     *
     * @throws \RuntimeException Si no es troba la carpeta.
     */
    public function obtenirCarpeta(
        MailboxInterface $mailbox,
        TipusCarpeta $tipusDesitjat,
    ): FolderInterface {
        $carpetes = $mailbox->folders()->get();

        // Primera prioritat: atributs especials IMAP.
        foreach ($carpetes as $carpeta) {
            $tipus = $this->determinarPerAtributs(
                $carpeta->flags(),
            );

            if ($tipus === $tipusDesitjat) {
                return $carpeta;
            }
        }

        // Segona prioritat: ruta configurada.
        $rutaConfigurada = $this->rutesConfigurades[$tipusDesitjat->value] ?? null;

        if (is_string($rutaConfigurada) && $rutaConfigurada !== '') {
            foreach ($carpetes as $carpeta) {
                if (
                    strcasecmp(
                        $carpeta->path(),
                        $rutaConfigurada,
                    ) === 0
                ) {
                    return $carpeta;
                }
            }
        }

        // Tercera prioritat: noms convencionals.
        foreach ($carpetes as $carpeta) {
            $tipus = $this->determinarPerNom(
                $carpeta->name(),
            );

            if ($tipus === $tipusDesitjat) {
                return $carpeta;
            }
        }

        throw new \RuntimeException(
            sprintf(
                'No se ha encontrado la carpeta IMAP del tipo "%s".',
                $tipusDesitjat->value,
            )
        );
    }

    /**
     * @param list<string> $flags
     */
    private function determinarPerAtributs(
        array $flags,
    ): ?TipusCarpeta {
        foreach ($flags as $flag) {
            if (!is_string($flag)) {
                continue;
            }

            $tipus = match (strtolower(trim($flag))) {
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

        return null;
    }

    private function determinarPerNom(string $nom): TipusCarpeta
    {
        return match (strtolower(trim($nom))) {
            'inbox' => TipusCarpeta::ENTRADA,

            'sent',
            'sent items',
            'sent messages',
            'sent mail' => TipusCarpeta::ENVIADOS,

            'drafts' => TipusCarpeta::BORRADORES,

            'trash',
            'deleted items' => TipusCarpeta::PAPELERA,

            'junk',
            'spam' => TipusCarpeta::SPAM,

            'archive',
            'archives' => TipusCarpeta::ARCHIVO,

            default => TipusCarpeta::OTROS,
        };
    }

    private function convertirTipus(string $tipus): ?TipusCarpeta
    {
        return TipusCarpeta::tryFrom($tipus);
    }
}
