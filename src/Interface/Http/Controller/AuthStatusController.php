<?php

// src/Interface/Http/Controller/AuthStatusController.php
namespace Interface\Http\Controller;

use Application\UseCase\GetAuthStatusUseCase;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class AuthStatusController
{
    public function __construct(private GetAuthStatusUseCase $getAuthStatusUseCase) {}

    #[Route('/api/auth/get', name: 'api_auth_get', methods: ['GET'])]
    public function getAuthStatus(Request $request): JsonResponse
    {
        // Suponemos que el JWT está en cookie 'token'
        $jwtToken = $request->cookies->get('token');

        $status = $this->getAuthStatusUseCase->execute($jwtToken);

        return new JsonResponse([
            'isAuthenticated' => $status->isAuthenticated,
            'isAdmin' => $status->isAdmin,
            'user' => [
                'id' => $status->userId,
                'firstName' => $status->firstName,
                'lastName' => $status->lastName,
                'email' => $status->email,
                'type' => $status->type,
            ],
        ]);
    }
}
