<?php

declare(strict_types=1);

namespace App\Infrastructure\Correu\Smtp;

use App\Domain\Correu\Entity\MissatgePerEnviar;
use App\Domain\Correu\Service\EnviadorCorreuInterface;
use App\Infrastructure\Correu\Signatura\GeneradorSignaturaCorreu;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

final readonly class SmtpEnviadorCorreu implements EnviadorCorreuInterface
{
    public function __construct(
        private TransportInterface $transport,
        private string $adrecaRemitent,
        private GeneradorSignaturaCorreu $generadorSignatura,
        private KernelInterface $kernel,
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

        $this->afegirContingut($email, $missatge);

        $this->transport->send($email);
    }

    private function afegirContingut(
        Email $email,
        MissatgePerEnviar $missatge,
    ): void {
        $contingutHtml = $missatge->contingutHtml;
        $contingutText = $missatge->contingutText;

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

            $email->html(
                $contingutHtml . '<br><br>' . $signaturaHtml
            );
        }

        if ($contingutText !== null) {
            $contingutText .= $this->generadorSignatura->generarText();
        } elseif ($contingutHtml !== null) {
            $contingutText = strip_tags($contingutHtml)
                . $this->generadorSignatura->generarText();
        }

        if ($contingutText !== null) {
            $email->text($contingutText);
        }
    }
}
