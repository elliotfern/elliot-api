<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Correu;

use App\Application\Correu\UseCase\EliminarEsborranyUseCase;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/correu/esborrany',
    name: 'api_correu_eliminar_esborrany',
    methods: ['DELETE']
)]
final class EliminarEsborranyController
{
    public function __construct(
        private readonly EliminarEsborranyUseCase $eliminarEsborranyUseCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $uid = $request->query->getInt('uid');
        $uidValidity = $request->query->getInt('uidValidity');

        if ($uid <= 0 || $uidValidity <= 0) {
            return $this->error(
                'El identificador del borrador no es válido.',
                400
            );
        }

        try {
            $id = new IdentificadorMissatge(
                $uid,
                $uidValidity,
            );

            $this->eliminarEsborranyUseCase->execute($id);

            return new JsonResponse([
                'success' => true,
                'message' => 'Borrador eliminado correctamente.',
                'errors' => [],
                'meta' => [],
                'data' => null,
            ]);
        } catch (\InvalidArgumentException $exception) {
            return $this->error(
                $exception->getMessage(),
                400
            );
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Error al eliminar el borrador.',
                ['exception' => $exception]
            );

            return $this->error(
                'No se ha podido eliminar el borrador.',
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
