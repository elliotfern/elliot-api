<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Persona;

use App\Application\Persona\UseCase\ActualizarPersonaUseCase;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use App\Presentation\Http\Dto\Persona\PersonaRequest;
use App\Presentation\Http\Dto\Persona\PersonaResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final readonly class ActualizarPersonaController
{
    public function __construct(
        private ActualizarPersonaUseCase $useCase,
        private ApiResponseFactory $responseFactory,
    ) {}

    #[Route('/api/persona/{id}', name: 'api_persona_actualitzar', methods: ['PUT', 'POST'])]
    public function __invoke(string $id, Request $request): JsonResponse
    {

        $dto = PersonaRequest::fromArray($request->getPayload()->all());

        $persona = $this->useCase->execute(
            $id,
            $dto->toUpdateInput(),
        );

        return $this->responseFactory->success(
            message: ApiMessages::success('update'),
            data: [
                'persona' => PersonaResponse::fromEntity($persona)->toArray(),
            ],
        );
    }
}
