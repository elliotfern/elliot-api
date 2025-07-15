<?php

namespace Application\UseCase;

use Domain\Repository\UserRepositoryInterface;
use Domain\ValueObject\Email;

class LoginUserUseCase
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function execute(string $email, string $password): bool
    {
        $emailVO = new Email($email);
        $user = $this->userRepository->findByEmail($emailVO);

        if (!$user) {
            return false;
        }

        return $user->checkPassword($password);
    }
}
