<?php

// src/Application/UseCase/CreateUserUseCase.php
namespace Application\UseCase;

use Domain\Entity\User;
use Domain\ValueObject\Email;
use Domain\ValueObject\UserType;
use Domain\Repository\UserRepositoryInterface;
use Application\Dto\CreateUserDto;

class CreateUserUseCase
{
    public function __construct(private UserRepositoryInterface $userRepository) {}

    public function execute(CreateUserDto $dto): User
    {
        $user = User::create(
            $dto->firstName,
            $dto->lastName,
            $dto->email,         // ya es Email ValueObject, no hace falta crear nuevo
            $dto->plainPassword, // recuerda que la propiedad se llama plainPassword, no password
            $dto->type,          // ya es UserType, no hay que hacer UserType::from()
            $dto->avatar
        );

        $this->userRepository->save($user);

        return $user;
    }
}
