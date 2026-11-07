<?php

declare(strict_types=1);

namespace App\Infrastructure\Shared;

use App\Application\Shared\UuidGenerator;
use Ramsey\Uuid\Uuid;

final class RamseyUuidGenerator implements UuidGenerator
{
    public function generateBinary(): string
    {
        return Uuid::uuid7()->getBytes();
    }
}
