<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Correu;

use App\Application\Correu\UseCase\EliminarMissatgeUseCase;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Domain\Correu\Exception\MissatgeJaEnPapereraException;

#[Route(
    '/api/correu/missatge',
    name: 'api_correu_eliminar_missatge',
    methods: ['DELETE']
)]
final class EliminarMissatgeController
{
    public function __construct(
        private readonly EliminarMissatgeUseCase $eliminarMissatgeUseCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $carpeta = $request->query->getString('carpeta');
        $uid = $request->query->getInt('uid');
        $uidValidity = $request->query->getInt('uidValidity');

        if (
            $carpeta === ''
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

            $this->eliminarMissatgeUseCase->execute(
                $carpeta,
                $id,
            );

            return new JsonResponse([
                'success' => true,
                'message' => 'Mensaje movido a la papelera correctamente.',
                'errors' => [],
                'meta' => [],
                'data' => null,
            ]);
        } catch (MissatgeJaEnPapereraException $exception) {
            return $this->error(
                $exception->getMessage(),
                409
            );
        } catch (\InvalidArgumentException $exception) {
            return $this->error(
                $exception->getMessage(),
                400
            );
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Error al eliminar el mensaje.',
                ['exception' => $exception]
            );

            return $this->error(
                'No se ha podido eliminar el mensaje.',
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
