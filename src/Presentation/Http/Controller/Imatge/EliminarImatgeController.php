<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Imatge;

use App\Application\Imatge\UseCase\EliminarImatgeUseCase;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EliminarImatgeController
{
    public function __construct(
        private readonly EliminarImatgeUseCase $useCase,
        private readonly ApiResponseFactory $responseFactory,
    ) {}

    #[Route(
        '/api/imatge/{id}',
        name: 'api_imatge_eliminar',
        methods: ['DELETE'],
    )]
    public function __invoke(string $id): JsonResponse
    {
        $this->useCase->execute($id);

        return $this->responseFactory->success(
            message: ApiMessages::success('delete'),
            data: [],
            httpCode: Response::HTTP_OK,
        );
    }
}
