<?php

namespace Interface\Http\Controller;

use Application\UseCase\CreatePersonaUseCase;
use Application\Dto\CreatePersonaRequestDto;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class CreatePersonaController
{
    public function __construct(private CreatePersonaUseCase $useCase) {}

    #[Route('/api/persona', name: 'create_persona', methods: ['POST'])]
    public function __invoke(Request $request): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);
            if (!is_array($data)) {
                return new JsonResponse([
                    'status' => 'error',
                    'message' => 'Cos de la sol·licitud invàlid (JSON).'
                ], 400);
            }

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
                $data['grupIds'] ?? []
            );

            $persona = $this->useCase->execute($dto);

            return new JsonResponse([
                'status' => 'success',
                'id'    => (string) $persona->getId(),
                'slug'  => $persona->getSlug()->value(),
            ], 201);
        } catch (\InvalidArgumentException $e) {
            return new JsonResponse([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 400);
        } catch (\Throwable $e) {
            return new JsonResponse([
                'status'  => 'error',
                'message' => 'No s\'ha pogut crear la persona.',
            ], 500);
        }
    }
}
