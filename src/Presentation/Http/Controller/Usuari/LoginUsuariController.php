<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Usuari;

use App\Application\Usuari\UseCase\LoginUsuariUseCase;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/usuaris/post/login', name: 'api_usuaris_login', methods: ['POST'])]
final class LoginUsuariController
{
    public function __construct(
        private readonly LoginUsuariUseCase $loginUseCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        try {
            $data = $request->toArray();
        } catch (\Throwable) {
            return $this->error('Invalid JSON body', 400);
        }

        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;

        if (
            !is_string($email)
            || $email === ''
            || !is_string($password)
            || $password === ''
        ) {
            return $this->error('Email and password are required', 400);
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return $this->error('Invalid email format', 400);
        }

        try {
            $result = $this->loginUseCase->execute($email, $password);

            $response = new JsonResponse([
                'success' => true,
                'message' => 'Obtenció de dades correctament.',
                'errors' => [],
                'meta' => [],
                'data' => [
                    'authenticated' => true,
                    'user' => $result['user'],
                ],
            ]);

            $host = $request->getHost();

            $cookieDomain = match (true) {
                $host === 'elliot.local' || str_ends_with($host, '.elliot.local')
                => '.elliot.local',

                $host === 'elliot.cat' || str_ends_with($host, '.elliot.cat')
                => '.elliot.cat',

                default => null,
            };

            $cookie = Cookie::create('token')
                ->withValue($result['token'])
                ->withExpires(new \DateTimeImmutable('+7 days'))
                ->withPath('/')
                ->withHttpOnly(true)
                ->withSecure($request->isSecure())
                ->withSameSite(Cookie::SAMESITE_LAX);

            if ($cookieDomain !== null) {
                $cookie = $cookie->withDomain($cookieDomain);
            }

            $response->headers->setCookie($cookie);

            return $response;
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Error durant l\'autenticació de l\'usuari.',
                ['exception' => $exception]
            );

            return $this->error(
                "S'ha produït un error en el procés.",
                401
            );
        }
    }

    private function error(
        string $message,
        int $statusCode,
    ): JsonResponse {
        return new JsonResponse([
            'success' => false,
            'message' => $message,
            'errors' => [],
            'meta' => [],
            'data' => null,
        ], $statusCode);
    }
}
