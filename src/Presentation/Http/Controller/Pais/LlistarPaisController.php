<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Pais;

use App\Application\Pais\UseCase\LlistarPaisUseCase;
use App\Domain\Pais\Entity\Pais;
use Psr\Log\LoggerInterface;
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
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(): JsonResponse
    {
        try {
            $paisos = $this->llistarPaisUseCase->execute();

            $data = array_map(
                static fn(Pais $pais): array => [
                    'id' => $pais->id()->toString(),
                    'pais' => $pais->pais(),
                    'created_at' => $pais->createdAt()->format(DATE_ATOM),
                    'updated_at' => $pais->updatedAt()->format(DATE_ATOM),
                ],
                $paisos
            );

            return new JsonResponse([
                'success' => true,
                'message' => 'Países obtenidos correctamente.',
                'errors' => [],
                'meta' => [],
                'data' => $data,
            ]);
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Error al listar los países.',
                ['exception' => $exception]
            );

            return $this->error(
                'No se han podido obtener los países.',
                500
            );
        }
    }

    private function error(
        string $message,
        int $status,
    ): JsonResponse {
        return new JsonResponse([
            'success' => false,
            'message' => $message,
            'errors' => [],
            'meta' => [],
            'data' => null,
        ], $status);
    }
}
