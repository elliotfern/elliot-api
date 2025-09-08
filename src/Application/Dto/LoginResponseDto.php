<?php

// src/Application/Dto/LoginResponseDto.php
namespace Application\Dto;

class LoginResponseDto
{
    public function __construct(
        public bool $success,
        public string $message,
        public ?string $jwt = null,
        public ?int $userType = null,
        public ?string $fullName = null,
        public ?string $userId = null
    ) {}
}
