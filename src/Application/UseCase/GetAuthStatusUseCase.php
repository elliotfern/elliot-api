<?php

// src/Application/UseCase/GetAuthStatusUseCase.php
namespace Application\UseCase;

use Application\Service\JwtVerifierInterface;
use Application\Dto\AuthStatusResponse;

class GetAuthStatusUseCase
{
    public function __construct(private JwtVerifierInterface $jwtVerifier) {}

    /**
     * @param string|null $jwtToken El token JWT extraído de cookie o header
     */
    public function execute(?string $jwtToken): AuthStatusResponse
    {
        if (!$jwtToken) {
            return new AuthStatusResponse(false, false);
        }

        try {
            $payload = $this->jwtVerifier->verify($jwtToken);

            $isAdmin = isset($payload['user_type']) && $payload['user_type'] === 1;

            return new AuthStatusResponse(true, $isAdmin);
        } catch (\Exception $e) {
            // Token inválido, expirado, etc.
            return new AuthStatusResponse(false, false);
        }
    }
}
