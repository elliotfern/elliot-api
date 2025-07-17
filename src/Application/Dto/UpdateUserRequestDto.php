<?php

// src/Application/Dto/UpdateUserRequestDto.php
namespace Application\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class UpdateUserRequestDto
{
    #[Assert\NotBlank]
    public string $id;

    #[Assert\NotBlank]
    public string $firstName;

    #[Assert\NotBlank]
    public string $lastName;

    #[Assert\Email]
    public string $email;

    public ?string $password = null; // opcional

    #[Assert\NotBlank]
    #[Assert\Choice(choices: [1, 2], message: 'Invalid user type')]
    public int $userType;

    public int $avatar = 0;
}
