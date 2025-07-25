<?php

declare(strict_types=1);

namespace Tests\Application\Mapper;

use PHPUnit\Framework\TestCase;
use Application\Mapper\CreateUserMapper;
use Application\Dto\CreateUserRequestDto;
use Domain\ValueObject\Email;
use Domain\ValueObject\UserType;

class CreateUserMapperTest extends TestCase
{
    public function testItMapsRequestDtoToDomainDto(): void
    {
        $requestDto = new CreateUserRequestDto();
        $requestDto->firstName = 'Elliot';
        $requestDto->lastName = 'Fernandez';
        $requestDto->email = 'elliot@example.com';
        $requestDto->password = 'secret123';
        $requestDto->userType = 1;
        $requestDto->avatar = 5;

        $domainDto = CreateUserMapper::fromRequest($requestDto);

        $this->assertEquals($requestDto->firstName, $domainDto->firstName);
        $this->assertEquals($requestDto->lastName, $domainDto->lastName);
        $this->assertEquals(new Email($requestDto->email), $domainDto->email);
        $this->assertEquals(UserType::ADMIN, $domainDto->type);
        $this->assertEquals($requestDto->avatar, $domainDto->avatar);
        $this->assertEquals($requestDto->password, $domainDto->plainPassword);
    }
}
