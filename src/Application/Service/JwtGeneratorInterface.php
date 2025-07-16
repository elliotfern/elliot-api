<?php

// src/Application/Service/JwtGeneratorInterface.php
namespace Application\Service;

interface JwtGeneratorInterface
{
    public function generate(array $payload): string;
}
