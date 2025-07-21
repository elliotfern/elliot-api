<?php

namespace Tests\Domain\ValueObject;

use Domain\ValueObject\UserType;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class UserTypeTest extends TestCase
{
    public function testValidUserTypeIsAccepted(): void
    {
        $userType = UserType::from(1); // por ejemplo, 1 = admin
        $this->assertEquals(1, $userType->value());
    }

    public function testInvalidUserTypeThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        UserType::from(999); // si no está definido
    }

    public function testEquality(): void
    {
        $type1 = UserType::from(1);
        $type2 = UserType::from(1);
        $type3 = UserType::from(2);

        $this->assertEquals($type1->value(), $type2->value());
        $this->assertNotEquals($type1->value(), $type3->value());
    }
}
