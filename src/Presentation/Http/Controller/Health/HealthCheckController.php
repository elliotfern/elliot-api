<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Health;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/health', name: 'api_health', methods: ['GET'])]
final class HealthCheckController
{
    public function __invoke(): JsonResponse
    {
        return new JsonResponse([
            'success' => true,
            'message' => 'API funcionando correctamente.',
            'errors' => [],
            'meta' => [],
            'data' => [
                'status' => 'ok',
            ],
        ]);
    }
}
