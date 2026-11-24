<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Pais;

use App\Application\Pais\UseCase\CrearPaisUseCase;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/pais', name: 'api_pais_crear', methods: ['POST'])]
final class CrearPaisController
{
    public function __construct(
        private readonly CrearPaisUseCase $crearPaisUseCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        try {
            $data = $request->toArray();

            $nom = $data['pais'] ?? '';

            $pais = $this->crearPaisUseCase->execute(
                is_string($nom) ? $nom : ''
            );

            return new JsonResponse([
                'success' => true,
                'message' => 'País creado correctamente.',
                'errors' => [],
                'meta' => [],
                'data' => [
                    'pais' => [
                        'id' => $pais->id()->toString(),
                        'pais' => $pais->pais(),
                        'created_at' => $pais->createdAt()->format(DATE_ATOM),
                        'updated_at' => $pais->updatedAt()->format(DATE_ATOM),
                    ],
                ],
            ], 201);
        } catch (\InvalidArgumentException $exception) {
            return $this->error(
                $exception->getMessage(),
                400
            );
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Error al crear el país.',
                ['exception' => $exception]
            );

            return $this->error(
                'No se ha podido crear el país.',
                500
            );
        }
    }

    /**
     * @param array<string, string> $errors
     */
    private function error(
        string $message,
        int $status,
        array $errors = [],
    ): JsonResponse {
        return new JsonResponse([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'meta' => [],
            'data' => null,
        ], $status);
    }
}
