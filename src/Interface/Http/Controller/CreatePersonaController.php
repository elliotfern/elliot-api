<?php

namespace Interface\Http\Controller;

use Application\UseCase\CreatePersonaUseCase;
use Application\Dto\CreatePersonaRequestDto;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class CreatePersonaController
{
    private CreatePersonaUseCase $useCase;

    public function __construct(CreatePersonaUseCase $useCase)
    {
        $this->useCase = $useCase;
    }

    #[Route('/api/persones', name: 'create_persona', methods: ['POST'])]
    public function __invoke(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $dto = new CreatePersonaRequestDto(
            $data['nom'],
            $data['cognoms'] ?? null,
            $data['slug'],
            $data['sexeId'] ?? null,
            $data['anyNaixement'] ?? null,
            $data['mesNaixement'] ?? null,
            $data['diaNaixement'] ?? null,
            $data['anyDefuncio'] ?? null,
            $data['mesDefuncio'] ?? null,
            $data['diaDefuncio'] ?? null,
            $data['paisAutorId'] ?? null,
            $data['ciutatNaixementId'] ?? null,
            $data['ciutatDefuncioId'] ?? null,
            $data['imgId'] ?? null,
            $data['web'] ?? null,
            $data['descripcio'] ?? null,
        );

        $persona = $this->useCase->execute($dto);

        return new JsonResponse([
            'status' => 'success',
            'id' => (string) $persona->getId(),
            'slug' => $persona->getSlug()->value(),
        ], 201);
    }
}
