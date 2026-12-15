<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Imatge;

use App\Application\Imatge\UseCase\ObtenirImatgeUseCase;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use App\Presentation\Http\Dto\Imatge\ImatgeResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ObtenirImatgeController
{
    public function __construct(
        private readonly ObtenirImatgeUseCase $useCase,
        private readonly ApiResponseFactory $responseFactory,
    ) {}

    #[Route(
        '/api/imatge/{id}',
        name: 'api_imatge_obtenir',
        methods: ['GET'],
    )]
    public function __invoke(string $id): JsonResponse
    {
        $imatge = $this->useCase->execute($id);

        $response = ImatgeResponse::fromEntity($imatge);

        return $this->responseFactory->success(
            message: ApiMessages::success('get'),
            data: [
                'imatge' => $response->toArray(),
            ],
            httpCode: Response::HTTP_OK,
        );
    }
}
