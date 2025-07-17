<?php

// src/Application/Dto/UserResponseDto.php
namespace Application\Dto;

class UserResponseDto
{
    public function __construct(
        public string $id,
        public string $email,
        public string $firstName,
        public string $lastName,
        public int $userType
    ) {}
}
