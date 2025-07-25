<?php

declare(strict_types=1);

namespace Tests\Application\UseCase;

use PHPUnit\Framework\TestCase;
use Application\UseCase\CreateUserUseCase;
use Domain\Repository\UserRepositoryInterface;
use Application\Dto\CreateUserDto;
use Domain\ValueObject\Email;
use Domain\ValueObject\UserType;
use Domain\Entity\User;

class CreateUserUseCaseTest extends TestCase
{
    public function testItCreatesAUserAndSavesIt(): void
    {
        // Arrange: Creamos el DTO con datos de prueba
        $firstName = 'Elliot';
        $lastName = 'Fernandez';
        $email = new Email('elliot@example.com');
        $plainPassword = 'secret123';
        $userType = UserType::ADMIN;  // ← cambio importante
        $avatar = 2;

        $dto = new CreateUserDto(
            firstName: $firstName,
            lastName: $lastName,
            email: $email,
            plainPassword: $plainPassword,
            type: $userType,
            avatar: $avatar
        );

        // Creamos el mock del repositorio
        $userRepository = $this->createMock(UserRepositoryInterface::class);

        // Esperamos que el método save sea llamado una vez con instancia de User
        $userRepository->expects($this->once())
            ->method('save')
            ->with($this->callback(function ($user) use ($dto) {
                return $user instanceof User &&
                    $user->getFirstName() === $dto->firstName &&
                    $user->getLastName() === $dto->lastName &&
                    (string) $user->getEmail() === (string) $dto->email &&
                    $user->getType()->value === $dto->type->value &&
                    $user->getAvatar() === $dto->avatar;
            }));

        // Act: Ejecutamos el caso de uso
        $useCase = new CreateUserUseCase($userRepository);
        $createdUser = $useCase->execute($dto);

        // Assert: verificamos que el usuario devuelto es coherente
        $this->assertInstanceOf(User::class, $createdUser);
        $this->assertEquals($dto->firstName, $createdUser->getFirstName());
        $this->assertEquals($dto->lastName, $createdUser->getLastName());
        $this->assertEquals((string) $dto->email, (string) $createdUser->getEmail());
        $this->assertEquals($dto->type->value, $createdUser->getType()->value);
        $this->assertEquals($dto->avatar, $createdUser->getAvatar());
        $this->assertTrue($createdUser->checkPassword($plainPassword));
    }
}
