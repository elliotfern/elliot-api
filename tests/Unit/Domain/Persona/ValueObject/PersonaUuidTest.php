<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Persona\ValueObject;

use App\Domain\Persona\ValueObject\PersonaUuid;
use App\Domain\Shared\Uuid;
use PHPUnit\Framework\TestCase;

final class PersonaUuidTest extends TestCase
{
    private const UUID = '018f1f3a-7b2c-7abc-8def-0123456789ab';

    public function testCanBeCreatedFromValidUuid(): void
    {
        $id = PersonaUuid::fromString(self::UUID);

        self::assertSame(self::UUID, $id->toString());
        self::assertSame(Uuid::toBinary(self::UUID), $id->toBytes());
        self::assertSame(self::UUID, (string) $id);
    }

    public function testNormalizesUuidToLowercase(): void
    {
        $id = PersonaUuid::fromString(
            '018F1F3A-7B2C-7ABC-8DEF-0123456789AB'
        );

        self::assertSame(self::UUID, $id->toString());
    }

    public function testCanBeCreatedFromBinaryUuid(): void
    {
        $binary = Uuid::toBinary(self::UUID);

        $id = PersonaUuid::fromBytes($binary);

        self::assertSame(self::UUID, $id->toString());
        self::assertSame($binary, $id->toBytes());
    }

    public function testTwoIdenticalUuidsAreEqual(): void
    {
        $first = PersonaUuid::fromString(self::UUID);
        $second = PersonaUuid::fromString(self::UUID);

        self::assertTrue($first->equals($second));
    }

    public function testTwoDifferentUuidsAreNotEqual(): void
    {
        $first = PersonaUuid::fromString(self::UUID);
        $second = PersonaUuid::fromString(
            '018f1f3a-7b2c-7abc-8def-0123456789ac'
        );

        self::assertFalse($first->equals($second));
    }

    public function testRejectsInvalidUuid(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        PersonaUuid::fromString('not-a-valid-uuid');
    }

    public function testRejectsEmptyUuid(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        PersonaUuid::fromString('');
    }

    public function testRejectsBinaryUuidWithInvalidLength(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        PersonaUuid::fromBytes('invalid');
    }
}
