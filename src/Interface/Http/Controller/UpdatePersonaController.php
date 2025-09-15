<?php

namespace Interface\Http\Controller;

use Application\UseCase\UpdatePersonaUseCase;
use Application\Dto\UpdatePersonaRequestDto;
use Infrastructure\Http\ApiResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use OpenApi\Attributes as OA;

class UpdatePersonaController
{
    public function __construct(private UpdatePersonaUseCase $useCase) {}

    #[Route('/api/persona/{id}', name: 'update_persona', methods: ['PUT', 'PATCH'])]
    #[OA\Put(
        path: '/api/persona/{id}',
        summary: 'Actualitza una persona existent',
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'Identificador UUID de la persona',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'nom', type: 'string'),
                    new OA\Property(property: 'cognoms', type: 'string', nullable: true),
                    new OA\Property(property: 'slug', type: 'string'),
                    new OA\Property(property: 'sexeId', type: 'integer', nullable: true),
                    new OA\Property(property: 'anyNaixement', type: 'integer', nullable: true),
                    new OA\Property(property: 'mesNaixement', type: 'integer', nullable: true),
                    new OA\Property(property: 'diaNaixement', type: 'integer', nullable: true),
                    new OA\Property(property: 'anyDefuncio', type: 'integer', nullable: true),
                    new OA\Property(property: 'mesDefuncio', type: 'integer', nullable: true),
                    new OA\Property(property: 'diaDefuncio', type: 'integer', nullable: true),
                    new OA\Property(property: 'paisAutorId', type: 'integer', nullable: true),
                    new OA\Property(property: 'ciutatNaixementId', type: 'integer', nullable: true),
                    new OA\Property(property: 'ciutatDefuncioId', type: 'integer', nullable: true),
                    new OA\Property(property: 'imgId', type: 'integer', nullable: true),
                    new OA\Property(property: 'web', type: 'string', nullable: true),
                    new OA\Property(property: 'descripcio', type: 'string', nullable: true),
                    new OA\Property(
                        property: 'grupIds',
                        type: 'array',
                        items: new OA\Items(type: 'string', format: 'uuid'),
                        nullable: true
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Persona actualitzada correctament',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'id', type: 'string'),
                        new OA\Property(property: 'slug', type: 'string'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Persona no trobada'),
            new OA\Response(response: 400, description: 'Dades invàlides')
        ]
    )]
    public function __invoke(string $id, Request $request): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);
            if (!$data) {
                return ApiResponse::error('Dades buides o malformades', [], 400);
            }

            $dto = new UpdatePersonaRequestDto(
                id: $id,
                nom: $data['nom'] ?? '',
                cognoms: $data['cognoms'] ?? null,
                slug: $data['slug'] ?? '',
                sexeId: $data['sexeId'] ?? null,
                anyNaixement: $data['anyNaixement'] ?? null,
                mesNaixement: $data['mesNaixement'] ?? null,
                diaNaixement: $data['diaNaixement'] ?? null,
                anyDefuncio: $data['anyDefuncio'] ?? null,
                mesDefuncio: $data['mesDefuncio'] ?? null,
                diaDefuncio: $data['diaDefuncio'] ?? null,
                paisAutorId: $data['paisAutorId'] ?? null,
                ciutatNaixementId: $data['ciutatNaixementId'] ?? null,
                ciutatDefuncioId: $data['ciutatDefuncioId'] ?? null,
                imgId: $data['imgId'] ?? null,
                web: $data['web'] ?? null,
                descripcio: $data['descripcio'] ?? null,
                grupIds: $data['grupIds'] ?? []  // reemplazo completo
            );

            $persona = $this->useCase->execute($dto);

            return ApiResponse::success('Persona actualitzada correctament.', [
                'id' => (string) $persona->getId(),
                'slug' => $persona->getSlug()->value(),
            ]);
        } catch (\RuntimeException $e) {
            return ApiResponse::error($e->getMessage(), [], 404);
        } catch (\Throwable $e) {
            return ApiResponse::error('Error actualitzant persona.', [$e->getMessage()], 500);
        }
    }
}
