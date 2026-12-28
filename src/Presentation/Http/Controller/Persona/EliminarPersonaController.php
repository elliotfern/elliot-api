<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Persona;

use App\Application\Persona\UseCase\EliminarPersonaUseCase;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final readonly class EliminarPersonaController
{
    public function __construct(
        private EliminarPersonaUseCase $useCase,
        private ApiResponseFactory $responseFactory,
    ) {}

    #[Route('/api/persona/{id}', name: 'api_persona_eliminar', methods: ['DELETE'])]
    public function __invoke(string $id): JsonResponse
    {
        $this->useCase->execute($id);

        return $this->responseFactory->success(
            message: ApiMessages::success('delete'),
            data: null,
            httpCode: Response::HTTP_OK,
        );
    }
}
