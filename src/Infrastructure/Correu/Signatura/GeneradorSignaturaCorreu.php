<?php

declare(strict_types=1);

namespace App\Infrastructure\Correu\Signatura;

final class GeneradorSignaturaCorreu
{
    private const CID_LOGO = 'hispantic-logo';

    public function generarHtml(bool $incloureLogo): string
    {
        $logoHtml = $incloureLogo
            ? '<img
                src="cid:' . self::CID_LOGO . '"
                alt="Hispantic"
                width="150"
                style="display: block; width: 150px; height: auto; border: 0;"
            >'
            : '';

        return '
            <table
                cellpadding="0"
                cellspacing="0"
                border="0"
                style="font-family: Arial, Helvetica, sans-serif; color: #333333;"
            >
                <tr>
                    <td style="padding-right: 20px; vertical-align: middle;">
                        ' . $logoHtml . '
                    </td>
                    <td style="vertical-align: middle; border-left: 2px solid #133b7c; padding-left: 20px;">
                        <p style="margin: 0 0 5px; font-size: 16px; font-weight: bold; color: #133b7c;">
                            Elliot Fernandez Hernandez
                        </p>

                        <p style="margin: 0 0 8px; font-size: 13px;">
                            Full-Stack Software Engineer
                        </p>

                        <p style="margin: 0 0 4px; font-size: 12px; color: #555555;">
                            PHP · Symfony · React · WordPress
                        </p>

                        <p style="margin: 0 0 10px; font-size: 12px; color: #555555;">
                            Scalable Architecture &amp; Digital Products
                        </p>

                        <p style="margin: 0 0 4px; font-size: 12px;">
                            <a href="mailto:elliot@hispantic.com" style="color: #133b7c; text-decoration: none;">
                                elliot@hispantic.com
                            </a>
                        </p>

                        <p style="margin: 0 0 4px; font-size: 12px;">
                            <a href="tel:+393778130921" style="color: #333333; text-decoration: none;">
                                +39 377 813 0921
                            </a>
                            /
                            <a href="tel:+34686298871" style="color: #333333; text-decoration: none;">
                                +34 686 29 88 71
                            </a>
                        </p>

                        <p style="margin: 0; font-size: 12px;">
                            <a href="https://hispantic.com" style="color: #133b7c; text-decoration: none;">
                                hispantic.com
                            </a>
                        </p>
                    </td>
                </tr>
            </table>
        ';
    }

    public function generarText(): string
    {
        return implode("\n", [
            '',
            '--',
            'Elliot Fernandez Hernandez',
            'Full-Stack Software Engineer',
            'PHP · Symfony · React · WordPress',
            'Scalable Architecture & Digital Products',
            '',
            'elliot@hispantic.com',
            '+39 377 813 0921 / +34 686 29 88 71',
            'https://hispantic.com',
        ]);
    }

    public function obtenirCidLogo(): string
    {
        return self::CID_LOGO;
    }
}
