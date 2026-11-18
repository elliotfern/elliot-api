<?php

declare(strict_types=1);

namespace App\Infrastructure\Correu\Imap;

use DirectoryTree\ImapEngine\Connection\ImapConnection;
use DirectoryTree\ImapEngine\Connection\Streams\ImapStream;

final class UidExpungeConnection extends ImapConnection
{
    public function __construct()
    {
        parent::__construct(new ImapStream());
    }

    public function uidExpunge(int $uid): void
    {
        if ($uid < 1) {
            throw new \InvalidArgumentException(
                'El UID del mensaje debe ser mayor que cero.'
            );
        }

        $this->send('UID EXPUNGE', [(string) $uid], $tag);

        $this->assertTaggedResponse($tag);
    }
}
