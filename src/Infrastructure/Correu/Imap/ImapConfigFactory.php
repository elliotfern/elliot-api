<?php

declare(strict_types=1);

namespace App\Infrastructure\Correu\Imap;

final readonly class ImapConfigFactory
{
    public function __construct(
        private string $host,
        private int $port,
        private string $username,
        private string $password,
        private string $encryption,
    ) {}

    public function create(): ImapConfig
    {
        return new ImapConfig(
            host: $this->host,
            port: $this->port,
            username: $this->username,
            password: $this->password,
            encryption: $this->encryption,
        );
    }
}
