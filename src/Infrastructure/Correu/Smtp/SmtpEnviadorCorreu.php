<?php

declare(strict_types=1);

namespace App\Infrastructure\Correu\Smtp;

use App\Domain\Correu\Entity\MissatgePerEnviar;
use App\Domain\Correu\Enum\TipusCarpeta;
use App\Domain\Correu\Service\EnviadorCorreuInterface;
use App\Infrastructure\Correu\Imap\ImapMissatgeWriter;
use App\Infrastructure\Correu\Signatura\GeneradorSignaturaCorreu;
use DirectoryTree\ImapEngine\Enums\ImapFlag;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use App\Domain\Correu\ValueObject\AdjuntPerEnviar;

final readonly class SmtpEnviadorCorreu implements EnviadorCorreuInterface
{
    public function __construct(
        private TransportInterface $transport,
        private string $adrecaRemitent,
        private GeneradorSignaturaCorreu $generadorSignatura,
        private KernelInterface $kernel,
        private ImapMissatgeWriter $imapMissatgeWriter,
        private LoggerInterface $logger,
    ) {}

    public function enviar(MissatgePerEnviar $missatge): void
    {
        $email = (new Email())
            ->from(new Address(
                $this->adrecaRemitent,
                'Elliot Fernandez Hernandez'
            ))
            ->subject($missatge->assumpte);

        foreach ($missatge->destinataris as $destinatari) {
            $email->addTo(
                new Address($destinatari->email, $destinatari->nom ?? '')
            );
        }

        foreach ($missatge->copia as $destinatari) {
            $email->addCc(
                new Address($destinatari->email, $destinatari->nom ?? '')
            );
        }

        foreach ($missatge->copiaOculta as $destinatari) {
            $email->addBcc(
                new Address($destinatari->email, $destinatari->nom ?? '')
            );
        }

        $this->afegirCapcaleresConversacio($email, $missatge);

        $this->afegirContingut($email, $missatge);

        $this->afegirAdjunts($email, $missatge->adjunts);

        $missatgeEnviat = $this->transport->send($email);

        if (!$missatgeEnviat instanceof SentMessage) {
            throw new \RuntimeException(
                'El transporte SMTP no ha confirmado el envío del mensaje.'
            );
        }

        $this->guardarCopiaEnviats($missatgeEnviat);
    }

    /**
     * Guarda una copia del mensaje MIME enviado.
     *
     * Un error de almacenamiento no debe provocar
     * que se repita un correo ya enviado.
     */
    private function guardarCopiaEnviats(
        SentMessage $missatgeEnviat,
    ): void {
        try {
            $this->imapMissatgeWriter->guardar(
                TipusCarpeta::ENVIADOS,
                $missatgeEnviat->toString(),
                [ImapFlag::Seen],
            );
        } catch (\Throwable $exception) {
            $this->logger->error(
                'El mensaje se ha enviado por SMTP, pero no se pudo guardar la copia en la carpeta de enviados.',
                [
                    'message_id' => $missatgeEnviat->getMessageId(),
                    'exception' => $exception,
                ],
            );
        }
    }

    private function afegirCapcaleresConversacio(
        Email $email,
        MissatgePerEnviar $missatge,
    ): void {
        if ($missatge->inReplyTo !== null) {
            $email->getHeaders()->addIdHeader(
                'In-Reply-To',
                $this->normalitzarIdentificador($missatge->inReplyTo),
            );
        }

        $referencies = $missatge->referencies;

        if ($missatge->inReplyTo !== null) {
            $referencies[] = $missatge->inReplyTo;
        }

        $referenciesNormalitzades = [];

        foreach ($referencies as $referencia) {
            $identificador = $this->normalitzarIdentificador($referencia);

            $referenciesNormalitzades[$identificador] = $identificador;
        }

        if ($referenciesNormalitzades !== []) {
            $email->getHeaders()->addIdHeader(
                'References',
                array_values($referenciesNormalitzades),
            );
        }
    }

    private function normalitzarIdentificador(
        string $identificador,
    ): string {
        return trim($identificador, '<>');
    }

    private function afegirContingut(
        Email $email,
        MissatgePerEnviar $missatge,
    ): void {
        $contingutHtml = $missatge->contingutHtml;
        $contingutText = $missatge->contingutText;

        $contingutCitatHtml = $missatge->contingutCitatHtml;
        $contingutCitatText = $missatge->contingutCitatText;

        if ($contingutHtml !== null) {
            $logoPath = $this->kernel->getProjectDir()
                . '/assets/images/hispantic.png';

            $logoDisponible = is_file($logoPath);

            if ($logoDisponible) {
                $email->embedFromPath(
                    $logoPath,
                    $this->generadorSignatura->obtenirCidLogo(),
                    'image/png',
                );
            }

            $signaturaHtml = $this->generadorSignatura
                ->generarHtml($logoDisponible);

            if (
                $contingutCitatHtml === null
                && $contingutCitatText !== null
            ) {
                $contingutCitatHtml = nl2br(
                    htmlspecialchars(
                        $contingutCitatText,
                        ENT_QUOTES | ENT_SUBSTITUTE,
                        'UTF-8',
                    )
                );
            }

            $partsHtml = [
                rtrim($contingutHtml),
                $signaturaHtml,
            ];

            if (
                $contingutCitatHtml !== null
                && trim($contingutCitatHtml) !== ''
            ) {
                $partsHtml[] = ltrim($contingutCitatHtml);
            }

            $email->html(implode('<br><br>', $partsHtml));
        }

        if ($contingutText === null && $contingutHtml !== null) {
            $contingutText = strip_tags($contingutHtml);
        }

        if ($contingutText !== null) {
            $contingutText = rtrim($contingutText)
                . $this->generadorSignatura->generarText();

            if (
                $contingutCitatText === null
                && $contingutCitatHtml !== null
            ) {
                $contingutCitatText = strip_tags($contingutCitatHtml);
            }

            if (
                $contingutCitatText !== null
                && trim($contingutCitatText) !== ''
            ) {
                $contingutText .= "\n\n" . ltrim($contingutCitatText);
            }

            $email->text($contingutText);
        }
    }

    /**
     * Añade los archivos adjuntos al mensaje MIME.
     *
     * @param list<AdjuntPerEnviar> $adjunts
     */
    private function afegirAdjunts(
        Email $email,
        array $adjunts,
    ): void {
        foreach ($adjunts as $adjunt) {
            $email->attach(
                $adjunt->contingut,
                $adjunt->nomFitxer,
                $adjunt->tipusMime,
            );
        }
    }
}
