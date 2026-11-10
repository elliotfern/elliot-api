<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Correu;

use App\Application\Correu\UseCase\EnviarEsborranyUseCase;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/correu/esborrany/enviar',
    name: 'api_correu_enviar_esborrany',
    methods: ['POST']
)]
final class EnviarEsborranyController
{
    public function __construct(
        private readonly EnviarEsborranyUseCase $enviarEsborranyUseCase,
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

            if (!is_array($payload)) {
                return $this->error(
                    'El contenido de la petición no es válido.',
                    400,
                );
            }

            $identificador = $payload['id'] ?? null;

            if (
                !is_array($identificador)
                || !isset(
                    $identificador['uid'],
                    $identificador['uid_validity'],
                )
                || !is_int($identificador['uid'])
                || !is_int($identificador['uid_validity'])
                || $identificador['uid'] <= 0
                || $identificador['uid_validity'] <= 0
            ) {
                return $this->error(
                    'El identificador del borrador no es válido.',
                    400,
                );
            }

            $id = new IdentificadorMissatge(
                $identificador['uid'],
                $identificador['uid_validity'],
            );

            $esborranyEliminat = $this->enviarEsborranyUseCase->execute($id);

            if (!$esborranyEliminat) {
                return new JsonResponse([
                    'success' => true,
                    'message' => 'El mensaje se ha enviado correctamente, pero no se ha podido eliminar el borrador.',
                    'errors' => [],
                    'meta' => [
                        'borrador_eliminado' => false,
                    ],
                    'data' => null,
                ]);
            }

            return new JsonResponse([
                'success' => true,
                'message' => 'Borrador enviado correctamente.',
                'errors' => [],
                'meta' => [
                    'borrador_eliminado' => true,
                ],
                'data' => null,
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
                'Error al enviar el borrador.',
                ['exception' => $exception],
            );

            return $this->error(
                'No se ha podido enviar el borrador.',
                500,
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
