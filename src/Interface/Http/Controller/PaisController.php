<?php

namespace Interface\Http\Controller;

use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use OpenApi\Attributes as OA;

use Application\UseCase\Pais\CreatePais;
use Application\UseCase\Pais\UpdatePais;
use Application\UseCase\Pais\DeletePais;
use Application\UseCase\Pais\GetPaisById;
use Application\UseCase\Pais\ListPaisos;
use Application\Dto\Pais\CreatePaisInput;
use Application\Dto\Pais\UpdatePaisInput;
use Application\Dto\Pais\ListPaisosQuery;
use Infrastructure\Http\ApiResponse;

#[Route('/api/paisos')]
final class PaisController
{
    public function __construct(
        private CreatePais $createPais,
        private UpdatePais $updatePais,
        private DeletePais $deletePais,
        private GetPaisById $getPaisById,
        private ListPaisos $listPaisos
    ) {}

    #[Route('', methods: ['GET'])]
    #[OA\Get(
        path: '/api/paisos',
        summary: 'Llista de països',
        tags: ['Paisos'],
        parameters: [
            new OA\Parameter(name: 'q', in: 'query', description: 'Filtre de text', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'page', in: 'query', description: 'Número de pàgina', required: false, schema: new OA\Schema(type: 'integer', default: 1)),
            new OA\Parameter(name: 'perPage', in: 'query', description: 'Resultats per pàgina', required: false, schema: new OA\Schema(type: 'integer', default: 20))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Llista de països',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'status', type: 'string'),
                        new OA\Property(property: 'data', type: 'object', properties: [
                            new OA\Property(property: 'items', type: 'array', items: new OA\Items(properties: [
                                new OA\Property(property: 'id', type: 'string'),
                                new OA\Property(property: 'pais_ca', type: 'string'),
                                new OA\Property(property: 'pais_en', type: 'string')
                            ])),
                            new OA\Property(property: 'total', type: 'integer'),
                            new OA\Property(property: 'page', type: 'integer'),
                            new OA\Property(property: 'perPage', type: 'integer'),
                            new OA\Property(property: 'pages', type: 'integer'),
                        ])
                    ]
                )
            )
        ]
    )]
    public function index(Request $req): JsonResponse
    {
        try {
            $q = $req->query->get('q');
            $page = (int)($req->query->get('page', 1));
            $perPage = (int)($req->query->get('perPage', 20));

            $result = $this->listPaisos->execute(new ListPaisosQuery($q, $page, $perPage));

            $items = array_map(fn($p) => [
                'id' => $p->getId()->toString(),
                'pais_ca' => $p->getNomCa(),
                'pais_en' => $p->getNomEn(),
            ], $result['items']);

            return ApiResponse::success('Llista de països obtinguda correctament.', [
                'items' => $items,
                'total' => $result['total'],
                'page' => $result['page'],
                'perPage' => $result['perPage'],
                'pages' => $result['pages'],
            ]);
        } catch (\Throwable $e) {
            return ApiResponse::error('No s\'ha pogut obtenir la llista de països.', [$e->getMessage()], 500);
        }
    }


    #[Route('', methods: ['POST'])]
    #[OA\Post(
        path: '/api/paisos',
        summary: 'Crear un país',
        tags: ['Paisos'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'pais_ca', type: 'string'),
                    new OA\Property(property: 'pais_en', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'País creat',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'status', type: 'string'),
                        new OA\Property(property: 'data', type: 'object', properties: [
                            new OA\Property(property: 'id', type: 'string'),
                            new OA\Property(property: 'pais_ca', type: 'string'),
                            new OA\Property(property: 'pais_en', type: 'string'),
                        ])
                    ]
                )
            )
        ]
    )]
    public function create(Request $req): JsonResponse
    {
        try {
            $payload = json_decode($req->getContent() ?: '[]', true);
            $paisCa = trim((string)($payload['pais_ca'] ?? ''));
            $paisEn = trim((string)($payload['pais_en'] ?? ''));

            if ($paisCa === '' || $paisEn === '') {
                return ApiResponse::error('pais_ca i pais_en són obligatoris.', [], 422);
            }

            $pais = $this->createPais->execute(new CreatePaisInput($paisCa, $paisEn));

            return ApiResponse::success('País creat correctament.', [
                'id' => $pais->getId()->toString(),
                'pais_ca' => $pais->getNomCa(),
                'pais_en' => $pais->getNomEn(),
            ], 201);
        } catch (\Throwable $e) {
            return ApiResponse::error('No s\'ha pogut crear el país.', [$e->getMessage()], 500);
        }
    }

    #[Route('/{id}', methods: ['GET'])]
    #[OA\Get(
        path: '/api/paisos/{id}',
        summary: 'Obtenir un país pel seu ID',
        tags: ['Paisos'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string'))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Detalls del país',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'status', type: 'string'),
                        new OA\Property(property: 'data', type: 'object', properties: [
                            new OA\Property(property: 'id', type: 'string'),
                            new OA\Property(property: 'pais_ca', type: 'string'),
                            new OA\Property(property: 'pais_en', type: 'string'),
                        ])
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'País no trobat')
        ]
    )]
    public function show(string $id): JsonResponse
    {
        try {
            $pais = $this->getPaisById->execute($id);
            if (!$pais) {
                return ApiResponse::error('País no trobat.', [], 404);
            }

            return ApiResponse::success('País obtingut correctament.', [
                'id' => $pais->getId()->toString(),
                'pais_ca' => $pais->getNomCa(),
                'pais_en' => $pais->getNomEn(),
            ]);
        } catch (\Throwable $e) {
            return ApiResponse::error('No s\'ha pogut obtenir el país.', [$e->getMessage()], 500);
        }
    }

    #[Route('/{id}', methods: ['PUT', 'PATCH'])]
    #[OA\Patch(
        path: '/api/paisos/{id}',
        summary: 'Actualitzar un país',
        tags: ['Paisos'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string'))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'pais_ca', type: 'string', nullable: true),
                    new OA\Property(property: 'pais_en', type: 'string', nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'País actualitzat',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'status', type: 'string'),
                        new OA\Property(property: 'data', type: 'object', properties: [
                            new OA\Property(property: 'id', type: 'string'),
                            new OA\Property(property: 'pais_ca', type: 'string'),
                            new OA\Property(property: 'pais_en', type: 'string'),
                        ])
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'País no trobat')
        ]
    )]
    public function update(string $id, Request $req): JsonResponse
    {
        try {
            $payload = json_decode($req->getContent() ?: '[]', true);
            $nomCa = array_key_exists('pais_ca', $payload) ? (string)$payload['pais_ca'] : null;
            $nomEn = array_key_exists('pais_en', $payload) ? (string)$payload['pais_en'] : null;

            if ($nomCa === null && $nomEn === null) {
                return ApiResponse::error('Cal indicar algun camp a actualitzar.', [], 400);
            }

            $pais = $this->updatePais->execute(new UpdatePaisInput($id, $nomCa, $nomEn));
            if (!$pais) {
                return ApiResponse::error('País no trobat.', [], 404);
            }

            return ApiResponse::success('País actualitzat correctament.', [
                'id' => $pais->getId()->toString(),
                'pais_ca' => $pais->getNomCa(),
                'pais_en' => $pais->getNomEn(),
            ]);
        } catch (\Throwable $e) {
            return ApiResponse::error('No s\'ha pogut actualitzar el país.', [$e->getMessage()], 500);
        }
    }

    #[Route('/{id}', methods: ['DELETE'])]
    #[OA\Delete(
        path: '/api/paisos/{id}',
        summary: 'Eliminar un país',
        tags: ['Paisos'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'País eliminat correctament'),
            new OA\Response(response: 404, description: 'País no trobat')
        ]
    )]
    public function delete(string $id): JsonResponse
    {
        try {
            $ok = $this->deletePais->execute($id);
            if (!$ok) {
                return ApiResponse::error('País no trobat.', [], 404);
            }
            return ApiResponse::success('País eliminat correctament.', []);
        } catch (\Throwable $e) {
            return ApiResponse::error('No s\'ha pogut eliminar el país.', [$e->getMessage()], 500);
        }
    }
}
