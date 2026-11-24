<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Pais;

use App\Application\Pais\Exception\PaisNoTrobatException;
use App\Application\Pais\UseCase\ObtenirPaisUseCase;
use App\Domain\Pais\ValueObject\PaisId;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/pais/{id}',
    name: 'api_pais_obtenir',
    methods: ['GET']
)]
final class ObtenirPaisController
{
    public function __construct(
        private readonly ObtenirPaisUseCase $obtenirPaisUseCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(string $id): JsonResponse
    {
        try {
            $pais = $this->obtenirPaisUseCase->execute(
                PaisId::fromString($id)
            );

            return new JsonResponse([
                'success' => true,
                'message' => 'País obtenido correctamente.',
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
                'Error al obtener el país.',
                ['exception' => $exception]
            );

            return $this->error(
                'No se ha podido obtener el país.',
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
