<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Infrastructure\Correu\Imap\ImapConfigFactory;
use App\Infrastructure\Correu\Imap\ImapMailboxFactory;
use App\Infrastructure\Correu\Imap\ImapEsborranyRepository;


$configFactory = new ImapConfigFactory(
    host: $_ENV['MAIL_IMAP_HOST'],
    port: (int) $_ENV['MAIL_IMAP_PORT'],
    username: $_ENV['MAIL_IMAP_USERNAME'],
    password: $_ENV['MAIL_IMAP_PASSWORD'],
    encryption: $_ENV['MAIL_IMAP_ENCRYPTION'],
);

$repository = new ImapEsborranyRepository(
    new ImapMailboxFactory($configFactory),
    $configFactory,
);

try {
    $esborranys = $repository->llistar();

    echo 'BORRADORES ENCONTRADOS: ' . count($esborranys) . PHP_EOL;

    foreach ($esborranys as $esborrany) {
        echo PHP_EOL;
        echo 'UID: ' . $esborrany->id?->uid . PHP_EOL;
        echo 'UIDVALIDITY: ' . $esborrany->id?->uidValidity . PHP_EOL;
        echo 'Asunto: ' . $esborrany->assumpte . PHP_EOL;
        echo 'Destinatarios: ' . count($esborrany->destinataris) . PHP_EOL;
        echo 'Texto: ' . strlen($esborrany->contingutText ?? '') . ' caracteres' . PHP_EOL;
        echo 'HTML: ' . strlen($esborrany->contingutHtml ?? '') . ' caracteres' . PHP_EOL;
    }
} catch (Throwable $exception) {
    echo 'ERROR: ' . $exception->getMessage() . PHP_EOL;
}
