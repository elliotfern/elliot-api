<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Ciutat;

use App\Application\Ciutat\UseCase\LlistarCiutatUseCase;
use App\Domain\Ciutat\ReadModel\CiutatAmbPais;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use App\Presentation\Http\Dto\Ciutat\CiutatResponse;
use App\Presentation\Http\Dto\Ciutat\PaisResumResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LlistarCiutatController
{
    public function __construct(
        private readonly LlistarCiutatUseCase $useCase,
        private readonly ApiResponseFactory $responseFactory,
    ) {}

    #[Route(
        '/api/ciutat',
        name: 'api_ciutat_llistar',
        methods: ['GET'],
    )]
    public function __invoke(): JsonResponse
    {
        $ciutats = $this->useCase->execute();

        $data = array_map(
            static function (CiutatAmbPais $item): array {
                $ciutat = $item->ciutat;

                return (new CiutatResponse(
                    id: $ciutat->id()->toString(),
                    ciutat: $ciutat->ciutat(),
                    descripcio: $ciutat->descripcio(),
                    pais: new PaisResumResponse(
                        id: $ciutat->paisId()->toString(),
                        pais: $item->pais,
                    ),
                    createdAt: $ciutat->createdAt(),
                    updatedAt: $ciutat->updatedAt(),
                ))->toArray();
            },
            $ciutats,
        );

        return $this->responseFactory->success(
            message: ApiMessages::success('get'),
            data: $data,
            meta: [
                'total' => count($data),
            ],
            httpCode: Response::HTTP_OK,
        );
    }
}
