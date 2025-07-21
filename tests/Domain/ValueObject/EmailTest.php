<?php

namespace Tests\Domain\ValueObject;

use Domain\ValueObject\Email;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class EmailTest extends TestCase
{
    public function testValidEmailIsAccepted(): void
    {
        $email = new Email('user@example.com');

        $this->assertEquals('user@example.com', $email->value());
        $this->assertEquals('user@example.com', (string) $email);
    }

    public function testInvalidEmailThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Email('not-an-email');
    }

    public function testEmailsWithDifferentAddressesAreNotEqual(): void
    {
        $email1 = new Email('a@example.com');
        $email2 = new Email('b@example.com');

        $this->assertNotEquals($email1->value(), $email2->value());
    }

    public function testEmailsWithSameAddressAreEqual(): void
    {
        $email1 = new Email('user@example.com');
        $email2 = new Email('user@example.com');

        $this->assertEquals($email1->value(), $email2->value());
    }
}
