<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Ciutat;

use App\Application\Ciutat\UseCase\EliminarCiutatUseCase;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EliminarCiutatController
{
    public function __construct(
        private readonly EliminarCiutatUseCase $useCase,
        private readonly ApiResponseFactory $responseFactory,
    ) {}

    #[Route(
        '/api/ciutat/{id}',
        name: 'api_ciutat_eliminar',
        methods: ['DELETE'],
    )]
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
