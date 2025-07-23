<?php

// src/Application/UseCase/LoginUserUseCase.php
namespace Application\UseCase;

use Domain\Repository\UserRepositoryInterface;
use Domain\ValueObject\Email;
use Application\Service\JwtGeneratorInterface;
use Application\Dto\LoginResponseDto;

class LoginUserUseCase
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private JwtGeneratorInterface $jwtGenerator
    ) {}

    public function execute(string $email, string $password): LoginResponseDto
    {
        $emailVO = new Email($email);
        $user = $this->userRepository->findByEmail($emailVO);

        if (!$user) {
            return new LoginResponseDto(false, 'No hem trobat aquest usuari');
        }

        if (!$user->checkPassword($password)) {
            return new LoginResponseDto(false, 'Contrasenya incorrecta');
        }

        $payload = [
            'user_id' => (string) $user->getId(),
            'email' => $user->getEmail()->value(),
            'firstName' => $user->getFirstName(),
            'lastName' => $user->getLastName(),
            'user_type' => $user->getType()->value,
            'kid' => 'key_api',
            'iat' => time(),
            'exp' => time() + 604800,
        ];

        $jwt = $this->jwtGenerator->generate($payload);

        return new LoginResponseDto(
            true,
            'Dades d\'usuari correctes',
            $jwt,
            $user->getType()->value,
            $user->getFullName()
        );
    }
}
