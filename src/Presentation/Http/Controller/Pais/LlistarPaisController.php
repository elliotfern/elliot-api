<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Pais;

use App\Application\Pais\UseCase\LlistarPaisUseCase;
use App\Domain\Pais\Entity\Pais;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/pais',
    name: 'api_pais_llistar',
    methods: ['GET']
)]
final class LlistarPaisController
{
    public function __construct(
        private readonly LlistarPaisUseCase $llistarPaisUseCase,
        private readonly ApiResponseFactory $responseFactory,
    ) {}

    public function __invoke(): JsonResponse
    {
        $paisos = $this->llistarPaisUseCase->execute();

        $data = array_map(
            static fn (Pais $pais): array => [
                'id' => $pais->id()->toString(),
                'pais' => $pais->pais(),
                'created_at' => $pais->createdAt()->format(DATE_ATOM),
                'updated_at' => $pais->updatedAt()->format(DATE_ATOM),
            ],
            $paisos
        );

        return $this->responseFactory->success(
            message: ApiMessages::success('get'),
            data: $data,
        );
    }
}
