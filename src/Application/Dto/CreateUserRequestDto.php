<?php

// src/Application/Dto/CreateUserRequest.php
namespace Application\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class CreateUserRequest
{
    #[Assert\NotBlank]
    public string $firstName;

    #[Assert\NotBlank]
    public string $lastName;

    #[Assert\NotBlank]
    #[Assert\Email]
    public string $email;

    #[Assert\NotBlank]
    public string $password;

    #[Assert\NotBlank]
    #[Assert\Choice(choices: [1, 2, 3], message: 'Invalid user type')] // ajusta según tu UserType enum
    public int $userType;

    #[Assert\NotNull]
    public int $avatar;
}
