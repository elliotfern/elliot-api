<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Pais;

use App\Application\Pais\UseCase\ObtenirPaisUseCase;
use App\Domain\Pais\ValueObject\PaisId;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/pais/{id}',
    name: 'api_pais_obtenir',
    methods: ['GET']
)]
final class ObtenirPaisController
{
    public function __construct(
        private readonly ObtenirPaisUseCase $obtenirPaisUseCase,
        private readonly ApiResponseFactory $responseFactory,
    ) {}

    public function __invoke(string $id): JsonResponse
    {
        $pais = $this->obtenirPaisUseCase->execute(
            PaisId::fromString($id)
        );

        return $this->responseFactory->success(
            message: ApiMessages::success('get'),
            data: [
                'id' => $pais->id()->toString(),
                'pais' => $pais->pais(),
                'created_at' => $pais->createdAt()->format(DATE_ATOM),
                'updated_at' => $pais->updatedAt()->format(DATE_ATOM),
            ],
        );
    }
}
