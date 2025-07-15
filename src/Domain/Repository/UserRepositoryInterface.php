<?php

namespace Domain\Repository;

use Domain\Entity\User;
use Domain\ValueObject\Email;
use Domain\ValueObject\UserId;

interface UserRepositoryInterface
{
    public function findById(UserId $id): ?User;

    public function findByEmail(Email $email): ?User;

    public function save(User $user): void;

    public function delete(UserId $id): void;

    /** @return User[] */
    public function findAll(): array;
}
