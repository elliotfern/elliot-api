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

        $responseDto = $this->loginUseCase->execute($email, $password);

        if (!$responseDto->success) {
            return new JsonResponse(['error' => $responseDto->message], 401);
        }

        // Establecer cookie del JWT
        if ($responseDto->jwt) {
            setcookie('token', $responseDto->jwt, [
                'expires' => time() + (10 * 24 * 60 * 60),
                'path' => '/',
                'domain' => 'elliot.cat',
                'secure' => true,
                'httponly' => true,
                'samesite' => 'Strict'
            ]);
        }

        return new JsonResponse([
            'success' => true,
            'message' => $responseDto->message,
            'user_type' => $responseDto->userType,
            'full_name' => $responseDto->fullName,
        ]);
    }
}
