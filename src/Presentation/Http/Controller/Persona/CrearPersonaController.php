<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Persona;

use App\Application\Persona\UseCase\CrearPersonaUseCase;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use App\Presentation\Http\Dto\Persona\PersonaRequest;
use App\Presentation\Http\Dto\Persona\PersonaResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final readonly class CrearPersonaController
{
    public function __construct(
        private CrearPersonaUseCase $useCase,
        private ApiResponseFactory $responseFactory,
    ) {}

    #[Route('/api/persona', name: 'api_persona_crear', methods: ['POST'])]
    public function __invoke(Request $request): JsonResponse
    {
        $dto = PersonaRequest::fromArray($request->getPayload()->all());

        $persona = $this->useCase->execute($dto->toCreateInput());

        return $this->responseFactory->success(
            message: ApiMessages::success('create'),
            data: [
                'persona' => PersonaResponse::fromEntity($persona)->toArray(),
            ],
            httpCode: 201,
        );
    }
}
