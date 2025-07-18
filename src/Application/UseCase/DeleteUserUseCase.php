<?php

// src/Application/UseCase/DeleteUserUseCase.php
namespace Application\UseCase;

use Domain\Repository\UserRepositoryInterface;
use Domain\ValueObject\UserId;

class DeleteUserUseCase
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function execute(string $id): void
    {
        $userId = new UserId($id);
        $this->userRepository->delete($userId);
    }
}
