<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Ciutat;

use App\Domain\Ciutat\ReadModel\CiutatAmbPais;
use App\Application\Ciutat\UseCase\LlistarCiutatUseCase;
use App\Presentation\Http\Dto\Ciutat\CiutatResponse;
use App\Presentation\Http\Dto\Ciutat\PaisResumResponse;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;

final class LlistarCiutatController
{
    public function __construct(
        private readonly LlistarCiutatUseCase $useCase,
        private readonly LoggerInterface $logger,
    ) {}

    #[Route(
        '/api/ciutat',
        name: 'api_ciutat_llistar',
        methods: ['GET'],
    )]
    public function __invoke(): JsonResponse
    {
        try {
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

            return new JsonResponse([
                'success' => true,
                'message' => 'Ciutats obtingudes correctament.',
                'errors' => [],
                'meta' => [
                    'total' => count($data),
                ],
                'data' => $data,
            ], Response::HTTP_OK);
        } catch (Throwable $exception) {
            $this->logger->error('Error llistant ciutats.', [
                'exception' => $exception,
            ]);

            return new JsonResponse([
                'success' => false,
                'message' => 'No s\'han pogut obtenir les ciutats.',
                'errors' => [],
                'meta' => [],
                'data' => null,
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
