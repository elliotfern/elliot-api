<?php

namespace Application\Mapper;

use Application\Dto\CreateUserRequestDto;
use Application\Dto\CreateUserDto;
use Domain\ValueObject\Email;
use Domain\ValueObject\UserType;

class CreateUserMapper
{
    public static function fromRequest(CreateUserRequestDto $requestDto): CreateUserDto
    {
        return new CreateUserDto(
            $requestDto->firstName,
            $requestDto->lastName,
            new Email($requestDto->email),
            $requestDto->password,
            UserType::from($requestDto->userType),
            $requestDto->avatar
        );
    }
}
