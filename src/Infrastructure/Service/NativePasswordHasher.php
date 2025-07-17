<?php

// src/Infrastructure/Service/NativePasswordHasher.php
namespace Infrastructure\Service;

use Application\Service\PasswordHasherInterface;

class NativePasswordHasher implements PasswordHasherInterface
{
    public function hash(string $plainPassword): string
    {
        return password_hash($plainPassword, PASSWORD_DEFAULT);
    }
}
