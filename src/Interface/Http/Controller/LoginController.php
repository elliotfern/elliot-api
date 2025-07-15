<?php

namespace Interface\Http\Controller;

use Application\UseCase\LoginUserUseCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class LoginController
{
    public function __construct(private LoginUserUseCase $loginUseCase) {}

    #[Route('/api/login', name: 'api_login', methods: ['POST'])]
    public function login(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;

        if (!$email || !$password) {
            return new JsonResponse(['error' => 'Email and password are required'], 400);
        }

        $success = $this->loginUseCase->execute($email, $password);

        if (!$success) {
            return new JsonResponse(['error' => 'Invalid credentials'], 401);
        }

        // Aquí podrías generar JWT o sesión, etc.
        return new JsonResponse(['message' => 'Login successful']);
    }
}
