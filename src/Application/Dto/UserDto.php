<?php

namespace Application\Dto;

use Domain\Entity\User;

class UserDto
{
    public string $id;
    public string $name;
    public string $email;
    public string $createdAt;
    public string $type;

    public function __construct(User $user)
    {
        $this->id = (string) $user->getId();
        $this->name = $user->getFullName();
        $this->email = $user->getEmail()->value();
        $this->createdAt = $user->getCreatedAt()->format('Y-m-d H:i:s');
        $this->type = $user->getType()->name;
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
