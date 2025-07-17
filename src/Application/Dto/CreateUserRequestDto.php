<?php

// src/Application/Dto/CreateUserRequest.php
namespace Application\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class CreateUserRequestDto
{
    #[Assert\NotBlank(message: "El camp 'firstName' no pot estar buit")]
    public string $firstName;

    #[Assert\NotBlank(message: "El camp 'lastName' no pot estar buit")]
    public string $lastName;

    #[Assert\NotBlank(message: "El camp 'email' no pot estar buit")]
    #[Assert\Email(message: "Email no és vàlid")]
    public string $email;

    #[Assert\NotBlank(message: "El camp 'password' no pot estar buit")]
    public string $password;

    #[Assert\NotBlank(message: "El camp 'userType' no pot estar buit")]
    #[Assert\Choice(choices: [1, 2, 3], message: "Tipus d'usuari no vàlid")]
    public int $userType;

    #[Assert\NotNull(message: "L'avatar no pot ser nul")]
    public int $avatar;
}
