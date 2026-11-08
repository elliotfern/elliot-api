<?php

declare(strict_types=1);

namespace App\Infrastructure\Correu\Imap;

final readonly class ImapConfig
{
    public function __construct(
        public string $host,
        public int $port,
        public string $username,
        public string $password,
        public string $encryption = 'ssl',
    ) {
        if (
            $this->host === ''
            || $this->username === ''
            || $this->password === ''
            || $this->port < 1
            || $this->port > 65535
        ) {
            throw new \InvalidArgumentException(
                'La configuración IMAP no es válida.'
            );
        }

        if (!in_array($this->encryption, ['ssl', 'tls'], true)) {
            throw new \InvalidArgumentException(
                'El cifrado IMAP debe ser ssl o tls.'
            );
        }
    }
}
