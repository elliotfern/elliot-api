<?php

namespace Tests\Domain\ValueObject;

use Domain\ValueObject\UserId;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class UserIdTest extends TestCase
{
    public function testValidUuidIsAccepted(): void
    {
        $uuid = '019710e4-90e4-735f-896a-f9d11d7106a1'; // UUID válido
        $userId = new UserId($uuid);
        $this->assertEquals($uuid, (string) $userId);
    }

    public function testInvalidUuidThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new UserId('invalid-uuid');
    }

    public function testUserIdsWithSameValueAreEqual(): void
    {
        $uuid = '019710e4-90e4-735f-896a-f9d11d7106a1';
        $userId1 = new UserId($uuid);
        $userId2 = new UserId($uuid);

        $this->assertEquals((string) $userId1, (string) $userId2);
    }

    public function testGenerateReturnsValidUuid(): void
    {
        $generated = UserId::generate();
        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-7[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i',
            (string) $generated
        );
    }
}
