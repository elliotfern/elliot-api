<?php

namespace Interface\Http\Controller;

use Application\UseCase\LoginUserUseCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Cookie;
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

        $response = new JsonResponse([
            'success' => true,
            'message' => $responseDto->message,
            'user_type' => $responseDto->userType,
            'full_name' => $responseDto->fullName,
        ]);

        // Establecer cookie del JWT en la respuesta HTTP
        if ($responseDto->jwt) {
            $cookie = Cookie::create('token')
                ->withValue($responseDto->jwt)
                ->withExpires(time() + 10 * 24 * 60 * 60)
                ->withPath('/')
                ->withDomain('elliot.cat')
                ->withSecure(true)
                ->withHttpOnly(true)
                ->withSameSite('Strict');

            $response->headers->setCookie($cookie);
        }

        return $response;
    }
}
