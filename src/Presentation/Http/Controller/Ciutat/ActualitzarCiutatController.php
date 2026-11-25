<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Ciutat;

use App\Application\Ciutat\UseCase\ActualitzarCiutatUseCase;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Shared\Exception\NotFoundException;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use App\Presentation\Http\Dto\Ciutat\ActualitzarCiutatRequest;
use App\Presentation\Http\Dto\Ciutat\CiutatResponse;
use App\Presentation\Http\Dto\Ciutat\PaisResumResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ActualitzarCiutatController
{
    public function __construct(
        private readonly ActualitzarCiutatUseCase $useCase,
        private readonly PaisRepository $paisRepository,
        private readonly ApiResponseFactory $responseFactory,
    ) {}

    #[Route(
        '/api/ciutat/{id}',
        name: 'api_ciutat_actualitzar',
        methods: ['PUT'],
    )]
    public function __invoke(string $id, Request $request): JsonResponse
    {
        $dto = ActualitzarCiutatRequest::fromArray(
            $request->toArray()
        );

        $ciutat = $this->useCase->execute(
            id: $id,
            nom: $dto->ciutat,
            descripcio: $dto->descripcio,
            paisId: $dto->paisId,
        );

        $pais = $this->paisRepository->findById($ciutat->paisId());

        if ($pais === null) {
            throw new NotFoundException(
                'El país associat a la ciutat no existeix.'
            );
        }

        $response = new CiutatResponse(
            id: $ciutat->id()->toString(),
            ciutat: $ciutat->ciutat(),
            descripcio: $ciutat->descripcio(),
            pais: new PaisResumResponse(
                id: $pais->id()->toString(),
                pais: $pais->pais(),
            ),
            createdAt: $ciutat->createdAt(),
            updatedAt: $ciutat->updatedAt(),
        );

        return $this->responseFactory->success(
            message: ApiMessages::success('update'),
            data: $response->toArray(),
            httpCode: Response::HTTP_OK,
        );
    }
}
