<?php

// src/Infrastructure/Service/JwtGenerator.php
namespace Infrastructure\Service;

use Application\Service\JwtGeneratorInterface;
use Infrastructure\Helper\JwtHelper;

class JwtGenerator implements JwtGeneratorInterface
{
    public function generate(array $payload): string
    {
        return JwtHelper::generateJwt($payload, $_ENV['TOKEN']);
    }
}
