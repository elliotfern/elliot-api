<?php

declare(strict_types=1);

namespace Tests\Application\UseCase;

use PHPUnit\Framework\TestCase;
use Application\UseCase\CreateUserUseCase;
use Domain\Repository\UserRepositoryInterface;
use Application\Dto\CreateUserRequestDto;
use Domain\ValueObject\UserType;
use Domain\Entity\User;

class CreateUserUseCaseTest extends TestCase
{
    public function testItCreatesAUserAndSavesIt(): void
    {
        // Arrange: Creamos el DTO con datos de prueba
        $requestDto = new CreateUserRequestDto(
            firstName: 'Elliot',
            lastName: 'Fernandez',
            email: 'elliot@example.com',
            password: 'secret123',
            userType: UserType::ADMIN->value,
            avatar: 2
        );

        // Creamos el mock del repositorio
        $userRepository = $this->createMock(UserRepositoryInterface::class);

        // Esperamos que el método save sea llamado una vez con instancia de User
        $userRepository->expects($this->once())
            ->method('save')
            ->with($this->callback(function ($user) use ($requestDto) {
                return $user instanceof User &&
                    $user->getFirstName() === $requestDto->firstName &&
                    $user->getLastName() === $requestDto->lastName &&
                    (string) $user->getEmail() === $requestDto->email &&
                    $user->getType()->value === $requestDto->userType &&
                    $user->getAvatar() === $requestDto->avatar;
            }));

        // Act: Ejecutamos el caso de uso
        $useCase = new CreateUserUseCase($userRepository);
        $createdUser = $useCase->execute($requestDto);

        // Assert: verificamos que el usuario devuelto es coherente
        $this->assertInstanceOf(User::class, $createdUser);
        $this->assertEquals($requestDto->firstName, $createdUser->getFirstName());
        $this->assertEquals($requestDto->lastName, $createdUser->getLastName());
        $this->assertEquals($requestDto->email, (string) $createdUser->getEmail());
        $this->assertEquals($requestDto->userType, $createdUser->getType()->value);
        $this->assertEquals($requestDto->avatar, $createdUser->getAvatar());
        $this->assertTrue($createdUser->checkPassword($requestDto->password));
    }
}
