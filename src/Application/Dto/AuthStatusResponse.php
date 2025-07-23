<?php

// src/Application/Dto/AuthStatusResponse.php
namespace Application\Dto;

class AuthStatusResponse
{
    public function __construct(
        public bool $isAuthenticated,
        public bool $isAdmin,
        public ?string $userId,
        public ?string $firstName,
        public ?string $lastName,
        public ?string $email,
        public ?string $type
    ) {}
}
