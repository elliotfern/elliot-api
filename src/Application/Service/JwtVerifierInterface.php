<?php

// src/Application/Service/JwtVerifierInterface.php
namespace Application\Service;

interface JwtVerifierInterface
{
    /**
     * Verifica el JWT y devuelve el payload decodificado (array)
     * @throws \Exception si el token no es válido
     */
    public function verify(string $jwt): array;
}
