<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Pais;

use App\Application\Pais\Exception\PaisNoTrobatException;
use App\Application\Pais\UseCase\ActualitzarPaisUseCase;
use App\Domain\Pais\ValueObject\PaisId;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/pais/{id}',
    name: 'api_pais_actualitzar',
    methods: ['PUT']
)]
final class ActualitzarPaisController
{
    public function __construct(
        private readonly ActualitzarPaisUseCase $actualitzarPaisUseCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(
        string $id,
        Request $request
    ): JsonResponse {
        try {
            $paisId = PaisId::fromString($id);

            $data = $request->toArray();

            $nom = $data['pais'] ?? '';

            $pais = $this->actualitzarPaisUseCase->execute(
                $paisId,
                is_string($nom) ? $nom : ''
            );

            return new JsonResponse([
                'success' => true,
                'message' => 'País actualizado correctamente.',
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
                'Error al actualizar el país.',
                ['exception' => $exception]
            );

            return $this->error(
                'No se ha podido actualizar el país.',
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
