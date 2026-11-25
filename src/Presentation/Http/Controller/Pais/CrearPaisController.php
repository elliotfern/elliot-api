<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Pais;

use App\Application\Pais\UseCase\CrearPaisUseCase;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/pais', name: 'api_pais_crear', methods: ['POST'])]
final class CrearPaisController
{
    public function __construct(
        private readonly CrearPaisUseCase $crearPaisUseCase,
        private readonly ApiResponseFactory $responseFactory,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->toArray();

        $nom = $data['pais'] ?? '';

        $pais = $this->crearPaisUseCase->execute(
            is_string($nom) ? $nom : ''
        );

        return $this->responseFactory->success(
            message: ApiMessages::success('create'),
            data: [
                'id' => $pais->id()->toString(),
                'pais' => $pais->pais(),
                'created_at' => $pais->createdAt()->format(DATE_ATOM),
                'updated_at' => $pais->updatedAt()->format(DATE_ATOM),
            ],
            httpCode: Response::HTTP_CREATED,
        );
    }
}
