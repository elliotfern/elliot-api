<?php

// src/Application/UseCase/CreateUserUseCase.php
namespace Application\UseCase;

use Domain\Entity\User;
use Domain\ValueObject\Email;
use Domain\ValueObject\UserType;
use Domain\Repository\UserRepositoryInterface;
use Application\Dto\CreateUserRequestDto;

class CreateUserUseCase
{
    public function __construct(private UserRepositoryInterface $userRepository) {}

    public function execute(CreateUserRequestDto $request): User
    {
        $user = User::create(
            $request->firstName,
            $request->lastName,
            new Email($request->email),
            $request->password,
            UserType::from($request->userType),
            $request->avatar
        );

        $this->userRepository->save($user);

        return $user;
    }
}
