<?php
// src/Application/UseCase/GetAuthStatusUseCase.php
namespace Application\UseCase;

use Application\Service\JwtVerifierInterface;
use Application\Dto\AuthStatusResponse;

class GetAuthStatusUseCase
{
    public function __construct(private JwtVerifierInterface $jwtVerifier) {}

    public function execute(?string $jwtToken): AuthStatusResponse
    {
        if (!$jwtToken) {
            return new AuthStatusResponse(false, false, null, null, null, null, null);
        }

        try {
            $payload = $this->jwtVerifier->verify($jwtToken);

            $isAdmin = isset($payload['user_type']) && $payload['user_type'] === 1;

            return new AuthStatusResponse(
                true,
                $isAdmin,
                $payload['user_id'] ?? null,
                $payload['first_name'] ?? null,
                $payload['last_name'] ?? null,
                $payload['email'] ?? null,
                $payload['user_type'] ?? null
            );
        } catch (\Exception $e) {
            return new AuthStatusResponse(false, false, null, null, null, null, null);
        }
    }
}
