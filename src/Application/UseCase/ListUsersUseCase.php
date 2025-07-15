<?php

namespace Application\UseCase;

use Domain\Repository\UserRepositoryInterface;
use Domain\Entity\User;

class ListUsersUseCase
{
    public function __construct(private UserRepositoryInterface $userRepository) {}

    /** @return User[] */
    public function execute(): array
    {
        return $this->userRepository->findAll();
    }
}
