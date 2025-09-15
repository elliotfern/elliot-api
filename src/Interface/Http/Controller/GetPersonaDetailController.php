<?php

namespace Interface\Http\Controller;

use Application\UseCase\GetPersonaDetailUseCase;
use Infrastructure\Http\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use OpenApi\Attributes as OA;

class GetPersonaDetailController
{
    public function __construct(private GetPersonaDetailUseCase $getPersonaDetailUseCase) {}

    #[Route('/api/persona/{slug}', name: 'get_persona_detail', methods: ['GET'])]
    #[OA\Get(
        path: '/api/persona/{slug}',
        summary: 'Obté el detall d\'una persona',
        parameters: [
            new OA\Parameter(
                name: 'slug',
                description: 'Identificador únic de la persona (slug)',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Detall de la persona',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'id', type: 'string'),
                        new OA\Property(property: 'nom', type: 'string'),
                        new OA\Property(property: 'cognoms', type: 'string', nullable: true),
                        new OA\Property(property: 'slug', type: 'string'),

                        new OA\Property(property: 'genere', type: 'string', nullable: true),
                        new OA\Property(property: 'genereId', type: 'integer', nullable: true),

                        new OA\Property(property: 'anyNaixement', type: 'integer', nullable: true),
                        new OA\Property(property: 'mesNaixement', type: 'integer', nullable: true),
                        new OA\Property(property: 'diaNaixement', type: 'integer', nullable: true),
                        new OA\Property(property: 'anyDefuncio', type: 'integer', nullable: true),
                        new OA\Property(property: 'mesDefuncio', type: 'integer', nullable: true),
                        new OA\Property(property: 'diaDefuncio', type: 'integer', nullable: true),

                        new OA\Property(property: 'paisAutor', type: 'string', nullable: true),
                        new OA\Property(property: 'paisAutorId', type: 'integer', nullable: true),

                        new OA\Property(property: 'ciutatNaixement', type: 'string', nullable: true),
                        new OA\Property(property: 'ciutatNaixementId', type: 'integer', nullable: true),
                        new OA\Property(property: 'ciutatDefuncio', type: 'string', nullable: true),
                        new OA\Property(property: 'ciutatDefuncioId', type: 'integer', nullable: true),

                        new OA\Property(property: 'img', type: 'string', nullable: true),
                        new OA\Property(property: 'imgId', type: 'integer', nullable: true),

                        new OA\Property(property: 'web', type: 'string', nullable: true),
                        new OA\Property(property: 'descripcio', type: 'string', nullable: true),

                        new OA\Property(
                            property: 'grups',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'string'),
                                    new OA\Property(property: 'nom', type: 'string')
                                ]
                            )
                        ),

                        new OA\Property(property: 'dateCreated', type: 'string', format: 'date'),
                        new OA\Property(property: 'dateModified', type: 'string', format: 'date', nullable: true),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Persona no trobada')
        ]
    )]
    public function __invoke(string $slug): JsonResponse
    {
        try {
            $dto = $this->getPersonaDetailUseCase->execute($slug);

            if (!$dto) {
                return new JsonResponse([
                    'status' => 'error',
                    'message' => 'Persona no trobada',
                ], 404);
            }

            return ApiResponse::success('Obtenció de persona correctament.', $dto);
        } catch (\Throwable $e) {
            return new JsonResponse([
                'status' => 'error',
                'message' => 'No s\'ha pogut obtenir la persona.',
                'errors' => [$e->getMessage()],
            ], 500);
        }
    }
}
