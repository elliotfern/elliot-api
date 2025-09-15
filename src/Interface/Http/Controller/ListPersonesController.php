<?php

namespace Interface\Http\Controller;

use Application\UseCase\ListPersonesUseCase;
use Application\Dto\PersonaSummaryDto;
use Infrastructure\Http\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use OpenApi\Attributes as OA;

class ListPersonesController
{
    public function __construct(private ListPersonesUseCase $listPersonesUseCase) {}

    #[Route('/api/persones', name: 'list_persones', methods: ['GET'])]
    #[OA\Get(
        path: '/api/persones',
        summary: 'Llista totes les persones',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Retorna una llista de persones',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'id', type: 'string'),
                            new OA\Property(property: 'nomComplet', type: 'string'),
                            new OA\Property(property: 'paisAutor', type: 'string', nullable: true),
                            new OA\Property(
                                property: 'grups',
                                type: 'array',
                                items: new OA\Items(type: 'string')
                            ),
                            new OA\Property(property: 'anys', type: 'string'),
                            new OA\Property(property: 'slug', type: 'string'),
                        ]
                    )
                )
            ),
            new OA\Response(response: 500, description: 'Error intern del servidor')
        ]
    )]
    public function __invoke(): JsonResponse
    {
        try {
            $persones = $this->listPersonesUseCase->execute();

            $data = array_map(
                fn(PersonaSummaryDto $dto) => $dto->toArray(),
                $persones
            );

            return ApiResponse::success('Obtenció de persones correctament.', $data);
        } catch (\Throwable $e) {
            return new JsonResponse([
                'status' => 'error',
                'message' => 'No s\'ha pogut obtenir la llista de persones.',
                'errors' => [$e->getMessage()],
            ], 500);
        }
    }
}
