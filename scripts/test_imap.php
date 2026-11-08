<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Domain\Correu\ValueObject\Paginacio;
use App\Infrastructure\Correu\Imap\ImapConfigFactory;
use App\Infrastructure\Correu\Imap\ImapMailboxFactory;
use App\Infrastructure\Correu\Imap\ImapMissatgeReader;
use Symfony\Component\Dotenv\Dotenv;

(new Dotenv())->bootEnv(dirname(__DIR__) . '/.env');

$configFactory = new ImapConfigFactory(
    host: $_ENV['MAIL_IMAP_HOST'],
    port: (int) $_ENV['MAIL_IMAP_PORT'],
    username: $_ENV['MAIL_IMAP_USERNAME'],
    password: $_ENV['MAIL_IMAP_PASSWORD'],
    encryption: $_ENV['MAIL_IMAP_ENCRYPTION'],
);

$mailboxFactory = new ImapMailboxFactory($configFactory);
$reader = new ImapMissatgeReader($mailboxFactory);

$missatges = $reader->llistar(
    carpeta: 'INBOX',
    paginacio: new Paginacio(limit: 10),
);

foreach ($missatges as $missatge) {
    printf(
        "UID: %d | De: %s | Asunto: %s | Fecha: %s | Leído: %s\n",
        $missatge->id->uid,
        $missatge->remitent->email,
        $missatge->assumpte,
        $missatge->data->format('Y-m-d H:i:s'),
        $missatge->llegit ? 'Sí' : 'No',
    );
}

printf("\nTotal recuperados: %d\n", count($missatges));

echo "\n--- PRUEBA DE LECTURA INDIVIDUAL ---\n";

$missatgesLlistats = $reader->llistar(
    'INBOX',
    new Paginacio(limit: 1),
);

if ($missatgesLlistats === []) {
    echo "No hay mensajes para probar.\n";
    exit(0);
}

$missatgeComplet = $reader->obtenir(
    'INBOX',
    $missatgesLlistats[0]->id,
);

if ($missatgeComplet === null) {
    echo "No se ha encontrado el mensaje.\n";
    exit(1);
}

echo "Asunto: {$missatgeComplet->assumpte}\n";
echo "Remitente: {$missatgeComplet->remitent->email}\n";
echo "Texto: " . strlen($missatgeComplet->contingutText ?? '') . " caracteres\n";
echo "HTML: " . strlen($missatgeComplet->contingutHtml ?? '') . " caracteres\n";
