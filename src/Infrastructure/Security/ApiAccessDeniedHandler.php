<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Http\Authorization\AccessDeniedHandlerInterface;

final class ApiAccessDeniedHandler implements AccessDeniedHandlerInterface
{
    public function handle(
        Request $request,
        AccessDeniedException $accessDeniedException,
    ): ?Response {
        return new JsonResponse([
            'success' => false,
            'message' => 'No tienes permisos para acceder a este recurso.',
            'errors' => [],
            'meta' => [],
            'data' => null,
        ], Response::HTTP_FORBIDDEN);
    }
}
