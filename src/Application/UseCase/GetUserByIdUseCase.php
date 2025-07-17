<?php
// src/Application/UseCase/GetUserByIdUseCase.php
namespace Application\UseCase;

use Domain\Repository\UserRepositoryInterface;
use Domain\ValueObject\UserId;
use Application\Dto\UserResponseDto;

class GetUserByIdUseCase
{
    public function __construct(private UserRepositoryInterface $userRepository) {}

    public function execute(string $id): ?UserResponseDto
    {
        $userId = new UserId($id);
        $user = $this->userRepository->findById($userId);

        if (!$user) {
            return null;
        }

        return new UserResponseDto(
            (string) $user->getId(),
            $user->getEmail()->value(),
            $user->getFirstName(),
            $user->getLastName(),
            $user->getType()->value() // suponiendo que UserType es un enum o VO con método value()
        );
    }
}
