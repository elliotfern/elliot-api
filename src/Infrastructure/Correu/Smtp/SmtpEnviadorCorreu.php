<?php

declare(strict_types=1);

namespace App\Infrastructure\Correu\Smtp;

use App\Domain\Correu\Entity\MissatgePerEnviar;
use App\Domain\Correu\Service\EnviadorCorreuInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

final readonly class SmtpEnviadorCorreu implements EnviadorCorreuInterface
{
    public function __construct(
        private MailerInterface $mailer,
        private string $adrecaRemitent,
    ) {}

    public function enviar(MissatgePerEnviar $missatge): void
    {
        $email = (new Email())
            ->from(new Address($this->adrecaRemitent))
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

        if ($missatge->contingutHtml !== null) {
            $email->html($missatge->contingutHtml);
        }

        if ($missatge->contingutText !== null) {
            $email->text($missatge->contingutText);
        } elseif ($missatge->contingutHtml !== null) {
            $email->text(strip_tags($missatge->contingutHtml));
        }

        error_log('[CORREU SMTP] Entrada en SmtpEnviadorCorreu::enviar()');

        try {
            error_log('[CORREU SMTP] Antes de ejecutar MailerInterface::send()');

            $this->mailer->send($email);

            error_log('[CORREU SMTP] MailerInterface::send() finalizado correctamente');
        } catch (\Throwable $exception) {
            error_log(
                '[CORREU SMTP] Error al enviar: '
                    . $exception::class
                    . ' - '
                    . $exception->getMessage()
            );

            throw $exception;
        }
    }
}
