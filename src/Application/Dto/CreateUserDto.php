<?php

namespace Application\Dto;

use Domain\ValueObject\Email;
use Domain\ValueObject\UserType;

class CreateUserDto
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public Email $email,
        public string $plainPassword,
        public UserType $type,
        public int $avatar
    ) {}
}
