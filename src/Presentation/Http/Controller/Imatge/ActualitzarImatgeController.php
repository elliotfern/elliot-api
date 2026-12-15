<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Imatge;

use App\Application\Imatge\UseCase\ActualitzarImatgeUseCase;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use App\Presentation\Http\Dto\Imatge\CrearImatgeRequest;
use App\Presentation\Http\Dto\Imatge\ImatgeResponse;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ActualitzarImatgeController
{
    public function __construct(
        private readonly ActualitzarImatgeUseCase $useCase,
        private readonly ApiResponseFactory $responseFactory,
    ) {}

    #[Route(
        '/api/imatge/{id}',
        name: 'api_imatge_actualitzar',
        methods: ['PUT'],
    )]
    public function __invoke(
        string $id,
        Request $request,
    ): JsonResponse {
        $fitxer = $request->files->get('fitxer');

        if (null !== $fitxer) {
            if (!$fitxer instanceof UploadedFile) {
                throw new \InvalidArgumentException('El fitxer proporcionat no és vàlid.');
            }

            if (!$fitxer->isValid()) {
                throw new \InvalidArgumentException('No s’ha pogut rebre correctament el fitxer.');
            }
        }

        $dto = CrearImatgeRequest::fromArray(
            $request->request->all(),
        );

        $imatge = $this->useCase->execute(
            id: $id,
            sourcePath: $fitxer instanceof UploadedFile
                ? $fitxer->getPathname()
                : null,
            nom: $dto->imatge,
            tipus: $dto->tipus,
            dataImatge: $dto->dataImatge,
            any: $dto->any,
        );

        $response = ImatgeResponse::fromEntity($imatge);

        return $this->responseFactory->success(
            message: ApiMessages::success('update'),
            data: [
                'imatge' => $response->toArray(),
            ],
            httpCode: Response::HTTP_OK,
        );
    }
}
