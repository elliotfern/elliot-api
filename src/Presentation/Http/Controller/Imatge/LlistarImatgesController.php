<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Imatge;

use App\Application\Imatge\UseCase\LlistarImatgesUseCase;
use App\Domain\Imatge\Entity\Imatge;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use App\Presentation\Http\Dto\Imatge\ImatgeResponse;
use App\Presentation\Http\Dto\Imatge\LlistarImatgesRequest;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final readonly class LlistarImatgesController
{
    public function __construct(
        private LlistarImatgesUseCase $useCase,
        private ApiResponseFactory $responseFactory,
    ) {}

    #[Route(
        '/api/imatges',
        name: 'api_imatges_llistar',
        methods: ['GET'],
    )]
    public function __invoke(Request $request): JsonResponse
    {
        $params = LlistarImatgesRequest::fromArray(
            $request->query->all(),
        );

        $result = $this->useCase->execute(
            page: $params->page,
            limit: $params->limit,
        );

        $imatges = array_map(
            static fn (Imatge $imatge): array => ImatgeResponse::fromEntity(
                $imatge,
            )->toArray(),
            $result['imatges'],
        );

        return $this->responseFactory->success(
            ApiMessages::success('list'),
            [
                'imatges' => $imatges,
            ],
            [
                'pagination' => [
                    'page' => $result['page'],
                    'limit' => $result['limit'],
                    'total' => $result['total'],
                    'total_pages' => $result['total_pages'],
                ],
            ],
            Response::HTTP_OK,
        );
    }
}
