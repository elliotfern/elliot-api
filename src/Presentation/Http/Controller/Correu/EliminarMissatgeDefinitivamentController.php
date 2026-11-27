<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Correu;

use App\Application\Correu\UseCase\EliminarMissatgeDefinitivamentUseCase;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/correu/missatge/definitiu',
    name: 'api_correu_eliminar_missatge_definitivament',
    methods: ['DELETE']
)]
final class EliminarMissatgeDefinitivamentController
{
    public function __construct(
        private readonly EliminarMissatgeDefinitivamentUseCase $useCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $carpeta = $request->query->getString('carpeta');
        $uid = $request->query->getInt('uid');
        $uidValidity = $request->query->getInt('uidValidity');

        if (
            '' === $carpeta
            || $uid <= 0
            || $uidValidity <= 0
        ) {
            return $this->error(
                'Los datos del mensaje no son válidos.',
                400
            );
        }

        try {
            $id = new IdentificadorMissatge(
                $uid,
                $uidValidity,
            );

            $this->useCase->execute(
                $carpeta,
                $id,
            );

            return new JsonResponse([
                'success' => true,
                'message' => 'Mensaje eliminado definitivamente.',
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
                'Error al eliminar definitivamente el mensaje.',
                ['exception' => $exception]
            );

            return $this->error(
                'No se ha podido eliminar definitivamente el mensaje.',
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
