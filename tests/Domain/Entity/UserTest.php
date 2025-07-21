<?php

namespace Tests\Domain\Entity;

use Domain\Entity\User;
use Domain\ValueObject\Email;
use Domain\ValueObject\UserId;
use Domain\ValueObject\UserType;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    private UserId $userId;
    private Email $email;
    private UserType $userType;
    private User $user;

    protected function setUp(): void
    {
        $this->userId = new UserId('019710e4-90e4-735f-896a-f9d11d7106a1');
        $this->email = new Email('test@example.com');
        $this->userType = UserType::from(1);

        $this->user = new User(
            $this->userId,
            'Elliot',
            'Fernandez',
            $this->email,
            password_hash('secret', PASSWORD_DEFAULT),
            new \DateTimeImmutable('2023-01-01 12:00:00'),
            $this->userType,
            1
        );
    }

    public function testGetters(): void
    {
        $this->assertEquals($this->userId, $this->user->getId());
        $this->assertEquals('Elliot', $this->user->getFirstName());
        $this->assertEquals('Fernandez', $this->user->getLastName());
        $this->assertEquals('Elliot Fernandez', $this->user->getFullName());
        $this->assertEquals($this->email, $this->user->getEmail());
        $this->assertTrue(password_verify('secret', $this->user->getPasswordHash()));
        $this->assertEquals(new \DateTimeImmutable('2023-01-01 12:00:00'), $this->user->getCreatedAt());
        $this->assertEquals($this->userType, $this->user->getType());
        $this->assertEquals(1, $this->user->getAvatar());
    }

    public function testCheckPasswordReturnsTrueForCorrectPassword(): void
    {
        $this->assertTrue($this->user->checkPassword('secret'));
    }

    public function testCheckPasswordReturnsFalseForIncorrectPassword(): void
    {
        $this->assertFalse($this->user->checkPassword('wrongpassword'));
    }

    public function testCreateFactoryMethodCreatesUserWithHashedPassword(): void
    {
        $user = User::create(
            'John',
            'Doe',
            new Email('john@example.com'),
            'mypassword',
            UserType::from(2),
            3
        );

        $this->assertEquals('John', $user->getFirstName());
        $this->assertEquals('Doe', $user->getLastName());
        $this->assertEquals('john@example.com', (string) $user->getEmail());
        $this->assertTrue(password_verify('mypassword', $user->getPasswordHash()));
        $this->assertInstanceOf(UserId::class, $user->getId());
        $this->assertInstanceOf(\DateTimeImmutable::class, $user->getCreatedAt());
        $this->assertEquals(UserType::from(2), $user->getType());
        $this->assertEquals(3, $user->getAvatar());
    }

    public function testChangeNameUpdatesFirstAndLastName(): void
    {
        $this->user->changeName('NewFirst', 'NewLast');
        $this->assertEquals('NewFirst', $this->user->getFirstName());
        $this->assertEquals('NewLast', $this->user->getLastName());
    }

    public function testChangeEmailUpdatesEmail(): void
    {
        $newEmail = new Email('new@example.com');
        $this->user->changeEmail($newEmail);
        $this->assertEquals($newEmail, $this->user->getEmail());
    }

    public function testChangePasswordHashUpdatesHash(): void
    {
        $newHash = password_hash('newpass', PASSWORD_DEFAULT);
        $this->user->changePasswordHash($newHash);
        $this->assertTrue(password_verify('newpass', $this->user->getPasswordHash()));
    }

    public function testChangePasswordHashesNewPlainPassword(): void
    {
        $this->user->changePassword('plainpass');
        $this->assertTrue($this->user->checkPassword('plainpass'));
    }

    public function testChangeTypeUpdatesUserType(): void
    {
        $newType = UserType::from(2);
        $this->user->changeType($newType);
        $this->assertEquals($newType, $this->user->getType());
    }

    public function testChangeAvatarUpdatesAvatar(): void
    {
        $this->user->changeAvatar(42);
        $this->assertEquals(42, $this->user->getAvatar());
    }
}
