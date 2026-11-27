<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Ciutat;

use App\Application\Ciutat\UseCase\CrearCiutatUseCase;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Shared\Exception\NotFoundException;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use App\Presentation\Http\Dto\Ciutat\CiutatResponse;
use App\Presentation\Http\Dto\Ciutat\CrearCiutatRequest;
use App\Presentation\Http\Dto\Ciutat\PaisResumResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/ciutat', name: 'api_ciutat_crear', methods: ['POST'])]
final class CrearCiutatController
{
    public function __construct(
        private readonly CrearCiutatUseCase $crearCiutatUseCase,
        private readonly PaisRepository $paisRepository,
        private readonly ApiResponseFactory $responseFactory,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->toArray();
        $dto = CrearCiutatRequest::fromArray($data);

        $ciutat = $this->crearCiutatUseCase->execute(
            nom: $dto->ciutat,
            descripcio: $dto->descripcio,
            paisId: $dto->paisId,
        );

        $pais = $this->paisRepository->findById($ciutat->paisId());

        if (null === $pais) {
            throw new NotFoundException('El país indicado no existe.');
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
            message: ApiMessages::success('create'),
            data: [
                'ciutat' => $response->toArray(),
            ],
            httpCode: 201,
        );
    }
}
