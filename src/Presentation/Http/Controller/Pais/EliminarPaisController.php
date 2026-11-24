<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Pais;

use App\Application\Pais\Exception\PaisNoTrobatException;
use App\Application\Pais\UseCase\EliminarPaisUseCase;
use App\Domain\Pais\ValueObject\PaisId;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/pais/{id}',
    name: 'api_pais_eliminar',
    methods: ['DELETE']
)]
final class EliminarPaisController
{
    public function __construct(
        private readonly EliminarPaisUseCase $eliminarPaisUseCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(string $id): JsonResponse
    {
        try {
            $paisId = PaisId::fromString($id);

            $this->eliminarPaisUseCase->execute($paisId);

            return new JsonResponse([
                'success' => true,
                'message' => 'País eliminado correctamente.',
                'errors' => [],
                'meta' => [],
                'data' => null,
            ]);
        } catch (\InvalidArgumentException $exception) {
            return $this->error(
                $exception->getMessage(),
                400
            );
        } catch (PaisNoTrobatException $exception) {
            return $this->error(
                $exception->getMessage(),
                404
            );
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Error al eliminar el país.',
                ['exception' => $exception]
            );

            return $this->error(
                'No se ha podido eliminar el país.',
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
