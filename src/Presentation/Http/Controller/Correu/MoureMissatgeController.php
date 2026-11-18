<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Correu;

use App\Application\Correu\UseCase\MoureMissatgeUseCase;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/correu/missatge/moure',
    name: 'api_correu_moure_missatge',
    methods: ['PATCH']
)]
final class MoureMissatgeController
{
    public function __construct(
        private readonly MoureMissatgeUseCase $moureMissatgeUseCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        try {
            $payload = json_decode(
                $request->getContent(),
                true,
                512,
                JSON_THROW_ON_ERROR,
            );

            if (!is_array($payload) || array_is_list($payload)) {
                return $this->error(
                    'El contenido de la petición no es válido.',
                    400,
                );
            }

            $carpetaOrigen = $payload['carpeta_origen'] ?? null;
            $carpetaDesti = $payload['carpeta_desti'] ?? null;
            $uid = $payload['uid'] ?? null;
            $uidValidity = $payload['uid_validity'] ?? null;

            if (
                !is_string($carpetaOrigen)
                || trim($carpetaOrigen) === ''
                || !is_string($carpetaDesti)
                || trim($carpetaDesti) === ''
            ) {
                throw new \InvalidArgumentException(
                    'Las carpetas de origen y destino son obligatorias.'
                );
            }

            if (
                !is_int($uid)
                || $uid <= 0
                || !is_int($uidValidity)
                || $uidValidity <= 0
            ) {
                throw new \InvalidArgumentException(
                    'El identificador del mensaje no es válido.'
                );
            }

            if ($carpetaOrigen === $carpetaDesti) {
                throw new \InvalidArgumentException(
                    'La carpeta de origen y destino no pueden ser la misma.'
                );
            }

            $identificador = new IdentificadorMissatge(
                uid: $uid,
                uidValidity: $uidValidity,
            );

            $nouIdentificador = $this->moureMissatgeUseCase->execute(
                trim($carpetaOrigen),
                trim($carpetaDesti),
                $identificador,
            );

            return new JsonResponse([
                'success' => true,
                'message' => 'Mensaje movido correctamente.',
                'errors' => [],
                'meta' => [],
                'data' => [
                    'uid' => $nouIdentificador->uid,
                    'uid_validity' => $nouIdentificador->uidValidity,
                ],
            ]);
        } catch (\JsonException) {
            return $this->error(
                'El JSON de la petición no es válido.',
                400,
            );
        } catch (\InvalidArgumentException $exception) {
            return $this->error(
                $exception->getMessage(),
                400,
            );
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Error al mover el mensaje de correo.',
                ['exception' => $exception],
            );

            return $this->error(
                'No se ha podido mover el mensaje.',
                500,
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
