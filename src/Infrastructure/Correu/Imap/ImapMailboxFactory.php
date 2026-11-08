<?php

declare(strict_types=1);

namespace App\Infrastructure\Correu\Imap;

use DirectoryTree\ImapEngine\Mailbox;

final readonly class ImapMailboxFactory
{
    public function __construct(
        private ImapConfigFactory $configFactory,
    ) {}

    public function create(): Mailbox
    {
        $config = $this->configFactory->create();

        return new Mailbox([
            'host' => $config->host,
            'port' => $config->port,
            'username' => $config->username,
            'password' => $config->password,
            'encryption' => $config->encryption,
            'validate_cert' => true,
            'timeout' => 30,
        ]);
    }
}
