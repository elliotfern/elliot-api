<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Persona;

use App\Application\Persona\UseCase\CrearPersonaAmbImatgeUseCase;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use App\Presentation\Http\Dto\Persona\PersonaRequest;
use App\Presentation\Http\Dto\Persona\PersonaResponse;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CrearPersonaController
{
    public function __construct(
        private readonly CrearPersonaAmbImatgeUseCase $useCase,
        private readonly ApiResponseFactory $responseFactory,
    ) {}

    #[Route(
        '/api/persona',
        name: 'api_persona_crear',
        methods: ['POST'],
    )]
    public function __invoke(Request $request): JsonResponse
    {
        $fitxer = $request->files->get('img_upload');

        if (null !== $fitxer && !$fitxer instanceof UploadedFile) {
            throw new \InvalidArgumentException('El fitxer d’imatge no és vàlid.');
        }

        if ($fitxer instanceof UploadedFile && !$fitxer->isValid()) {
            throw new \InvalidArgumentException('No s’ha pogut rebre correctament el fitxer.');
        }

        $dto = PersonaRequest::fromArray(
            $request->getPayload()->all(),
        );

        $persona = $this->useCase->execute(
            input: $dto->toCreateInput(),
            sourcePath: $fitxer?->getPathname(),
            nomImatge: $dto->imatge,
        );

        $response = PersonaResponse::fromEntity($persona);

        return $this->responseFactory->success(
            message: ApiMessages::success('create'),
            data: [
                'persona' => $response->toArray(),
            ],
            httpCode: Response::HTTP_CREATED,
        );
    }
}
