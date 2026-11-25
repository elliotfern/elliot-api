<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Pais;

use App\Application\Pais\UseCase\EliminarPaisUseCase;
use App\Domain\Pais\ValueObject\PaisId;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/pais/{id}',
    name: 'api_pais_eliminar',
    methods: ['DELETE']
)]
final class EliminarPaisController
{
    public function __construct(
        private readonly EliminarPaisUseCase $eliminarPaisUseCase,
        private readonly ApiResponseFactory $responseFactory,
    ) {}

    public function __invoke(string $id): JsonResponse
    {
        $paisId = PaisId::fromString($id);

        $this->eliminarPaisUseCase->execute($paisId);

        return $this->responseFactory->success(
            message: ApiMessages::success('delete'),
            data: null,
            httpCode: Response::HTTP_OK,
        );
    }
}
