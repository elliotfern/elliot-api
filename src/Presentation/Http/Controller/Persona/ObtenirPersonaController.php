<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Persona;

use App\Application\Persona\UseCase\ObtenirPersonaUseCase;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use App\Presentation\Http\Dto\Persona\PersonaResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final readonly class ObtenirPersonaController
{
    public function __construct(
        private ObtenirPersonaUseCase $useCase,
        private ApiResponseFactory $responseFactory,
    ) {}

    #[Route('/api/persona/{slug}', name: 'api_persona_obtenir', methods: ['GET'])]
    public function __invoke(string $slug): JsonResponse
    {
        $persona = $this->useCase->execute($slug);

        return $this->responseFactory->success(
            message: ApiMessages::success('get'),
            data: PersonaResponse::fromReadModel($persona)->toArray(),
            httpCode: Response::HTTP_OK,
        );
    }
}
