<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Pais;

use App\Application\Pais\UseCase\ActualitzarPaisUseCase;
use App\Domain\Pais\ValueObject\PaisId;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/pais/{id}',
    name: 'api_pais_actualitzar',
    methods: ['PUT']
)]
final class ActualitzarPaisController
{
    public function __construct(
        private readonly ActualitzarPaisUseCase $actualitzarPaisUseCase,
        private readonly ApiResponseFactory $responseFactory,
    ) {}

    public function __invoke(
        string $id,
        Request $request,
    ): JsonResponse {
        $paisId = PaisId::fromString($id);

        $data = $request->toArray();

        $nom = $data['pais'] ?? '';

        $pais = $this->actualitzarPaisUseCase->execute(
            $paisId,
            is_string($nom) ? $nom : ''
        );

        return $this->responseFactory->success(
            message: ApiMessages::success('update'),
            data: [
                'id' => $pais->id()->toString(),
                'pais' => $pais->pais(),
                'created_at' => $pais->createdAt()->format(DATE_ATOM),
                'updated_at' => $pais->updatedAt()->format(DATE_ATOM),
            ],
            httpCode: Response::HTTP_OK,
        );
    }
}
