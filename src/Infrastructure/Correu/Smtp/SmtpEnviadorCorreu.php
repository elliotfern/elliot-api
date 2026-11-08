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

        // Diagnòstic temporal.
        $fitxerLog = '/home/epgylzqu/symfony_elliot_cat_backend/var/correu_smtp_debug.log';

        $registrar = static function (string $missatgeLog) use ($fitxerLog): void {
            file_put_contents(
                $fitxerLog,
                date('Y-m-d H:i:s') . ' ' . $missatgeLog . PHP_EOL,
                FILE_APPEND | LOCK_EX
            );
        };

        $registrar('Entrada en SmtpEnviadorCorreu::enviar()');
        $registrar('Mailer class: ' . get_debug_type($this->mailer));

        $registrar(
            'SMTP host: ' . (getenv('MAIL_SMTP_HOST') ?: 'NO DEFINIDO')
        );

        $registrar(
            'SMTP port: ' . (getenv('MAIL_SMTP_PORT') ?: 'NO DEFINIDO')
        );

        $registrar(
            'SMTP username: ' . (getenv('MAIL_SMTP_USERNAME') ?: 'NO DEFINIDO')
        );

        try {
            $registrar('Antes de MailerInterface::send()');

            $this->mailer->send($email);

            $registrar('MailerInterface::send() finalitzat correctament');
        } catch (\Throwable $exception) {
            $registrar(
                'Error: ' . $exception::class . ' - ' . $exception->getMessage()
            );

            throw $exception;
        }
    }
}
