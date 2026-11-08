<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Correu;

use App\Application\Correu\UseCase\MarcarMissatgeComLlegitUseCase;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/correu/missatge/llegit',
    name: 'api_correu_marcar_missatge_llegit',
    methods: ['PATCH']
)]
final class MarcarMissatgeComLlegitController
{
    public function __construct(
        private readonly MarcarMissatgeComLlegitUseCase $useCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        try {
            $data = $request->toArray();

            $carpeta = $data['carpeta'] ?? null;
            $uid = $data['uid'] ?? null;
            $uidValidity = $data['uidValidity'] ?? null;
            $llegit = $data['llegit'] ?? null;

            if (!is_string($carpeta) || trim($carpeta) === '') {
                return $this->error('La carpeta es obligatoria.', 400);
            }

            if (!is_int($uid) || !is_int($uidValidity)) {
                return $this->error('El UID y UIDVALIDITY deben ser enteros.', 400);
            }

            if (!is_bool($llegit)) {
                return $this->error('El campo llegit debe ser booleano.', 400);
            }

            $id = new IdentificadorMissatge($uid, $uidValidity);

            $this->useCase->execute($carpeta, $id, $llegit);

            return new JsonResponse([
                'success' => true,
                'message' => $llegit
                    ? 'Mensaje marcado como leído.'
                    : 'Mensaje marcado como no leído.',
                'errors' => [],
                'meta' => [],
                'data' => [
                    'uid' => $uid,
                    'uid_validity' => $uidValidity,
                    'llegit' => $llegit,
                ],
            ]);
        } catch (\InvalidArgumentException $exception) {
            return $this->error($exception->getMessage(), 400);
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Error al modificar el estado de lectura del mensaje.',
                ['exception' => $exception]
            );

            return $this->error(
                'No se ha podido modificar el estado del mensaje.',
                500
            );
        }
    }

    private function error(string $message, int $status): JsonResponse
    {
        return new JsonResponse([
            'success' => false,
            'message' => $message,
            'errors' => [],
            'meta' => [],
            'data' => null,
        ], $status);
    }
}
