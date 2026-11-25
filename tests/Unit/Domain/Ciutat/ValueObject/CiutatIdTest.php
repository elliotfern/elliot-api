<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Ciutat\ValueObject;

use App\Domain\Ciutat\ValueObject\CiutatId;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

final class CiutatIdTest extends TestCase
{
    public function testCanBeCreatedFromValidUuid(): void
    {
        $uuid = Uuid::uuid7();

        $id = CiutatId::fromString($uuid->toString());

        self::assertSame($uuid->getBytes(), $id->value());
        self::assertSame($uuid->toString(), $id->toString());
    }

    public function testRejectsInvalidUuid(): void
    {
        $this->expectException(InvalidArgumentException::class);

        CiutatId::fromString('not-a-valid-uuid');
    }

    public function testRejectsEmptyUuid(): void
    {
        $this->expectException(InvalidArgumentException::class);

        CiutatId::fromString('');
    }
}
