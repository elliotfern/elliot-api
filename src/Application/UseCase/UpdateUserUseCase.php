<?php

// src/Application/UseCase/UpdateUserUseCase.php
namespace Application\UseCase;

use Application\Dto\UpdateUserRequestDto;
use Domain\Repository\UserRepositoryInterface;
use Domain\ValueObject\Email;
use Domain\ValueObject\UserId;
use Domain\ValueObject\UserType;
use Application\Service\PasswordHasherInterface;

class UpdateUserUseCase
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private PasswordHasherInterface $passwordHasher
    ) {}

    public function execute(UpdateUserRequestDto $dto): void
    {
        $userId = new UserId($dto->id);
        $user = $this->userRepository->findById($userId);

        if (!$user) {
            throw new \RuntimeException("Usuari no trobat.");
        }

        $user->changeName($dto->firstName, $dto->lastName);
        $user->changeEmail(new Email($dto->email));
        $user->changeType(UserType::from($dto->userType));
        $user->changeAvatar($dto->avatar);

        if ($dto->password !== null && $dto->password !== '') {
            $hashed = $this->passwordHasher->hash($dto->password);
            $user->changePasswordHash($hashed);
        }

        $this->userRepository->update($user);
    }
}
