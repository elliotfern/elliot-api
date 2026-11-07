<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Usuari;

use App\Application\Usuari\UseCase\MeUsuariUseCase;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/usuaris/get/me', name: 'api_usuaris_me', methods: ['GET'])]
final class MeUsuariController
{
    public function __construct(
        private readonly MeUsuariUseCase $useCase,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        try {
            $result = $this->useCase->execute(
                $request->cookies->get('token', '')
            );

            return new JsonResponse([
                'success' => true,
                'message' => 'Usuari autenticat correctament',
                'errors' => [],
                'meta' => [],
                'data' => $result,
            ]);
        } catch (\RuntimeException $exception) {
            return new JsonResponse([
                'success' => false,
                'message' => $exception->getMessage(),
                'errors' => [],
                'meta' => [],
                'data' => null,
            ], 401);
        }
    }
}
