<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Application\Security\TokenService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;

final class JwtCookieAuthenticator extends AbstractAuthenticator
{
    public function __construct(
        private readonly TokenService $tokenService,
    ) {}

    public function supports(Request $request): bool
    {
        $path = $request->getPathInfo();

        if (!str_starts_with($path, '/api/')) {
            return false;
        }

        if (
            $request->isMethod('POST')
            && in_array($path, [
                '/api/usuaris/post/login',
                '/api/usuaris/post/registre',
            ], true)
        ) {
            return false;
        }

        return $request->cookies->has('token');
    }

    public function authenticate(Request $request): SelfValidatingPassport
    {
        $token = $request->cookies->get('token');

        if (!is_string($token) || $token === '') {
            throw new CustomUserMessageAuthenticationException(
                'Autenticación requerida.'
            );
        }

        try {
            $claims = $this->tokenService->decode($token);
        } catch (\Throwable) {
            throw new CustomUserMessageAuthenticationException(
                'El token no es válido o ha caducado.'
            );
        }

        $userId = $claims['user_id'] ?? null;
        $role = $claims['role'] ?? null;

        if (!is_string($userId) || $userId === '') {
            throw new CustomUserMessageAuthenticationException(
                'La identidad del usuario no es válida.'
            );
        }

        if (!is_string($role)) {
            $role = '';
        }

        return new SelfValidatingPassport(
            new UserBadge(
                $userId,
                static fn(): JwtUser => new JwtUser($userId, $role)
            )
        );
    }

    public function onAuthenticationSuccess(
        Request $request,
        TokenInterface $token,
        string $firewallName,
    ): ?Response {
        return null;
    }

    public function onAuthenticationFailure(
        Request $request,
        AuthenticationException $exception,
    ): Response {
        return new JsonResponse([
            'success' => false,
            'message' => 'No autorizado.',
            'errors' => [],
            'meta' => [],
            'data' => null,
        ], Response::HTTP_UNAUTHORIZED);
    }
}
