<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Ciutat;

use App\Application\Ciutat\UseCase\CrearCiutatUseCase;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Shared\Exception\NotFoundException;
use App\Presentation\Http\Dto\Ciutat\CrearCiutatRequest;
use App\Presentation\Http\Dto\Ciutat\CiutatResponse;
use App\Presentation\Http\Dto\Ciutat\PaisResumResponse;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/ciutat', name: 'api_ciutat_crear', methods: ['POST'])]
final class CrearCiutatController
{
    public function __construct(
        private readonly CrearCiutatUseCase $crearCiutatUseCase,
        private readonly PaisRepository $paisRepository,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        try {
            $data = $request->toArray();
            $dto = CrearCiutatRequest::fromArray($data);

            $ciutat = $this->crearCiutatUseCase->execute(
                nom: $dto->ciutat,
                descripcio: $dto->descripcio,
                paisId: $dto->paisId,
            );

            $pais = $this->paisRepository->findById($ciutat->paisId());

            if ($pais === null) {
                throw new NotFoundException('El país indicado no existe.');
            }

            $response = new CiutatResponse(
                id: $ciutat->id()->toString(),
                ciutat: $ciutat->ciutat(),
                descripcio: $ciutat->descripcio(),
                pais: new PaisResumResponse(
                    id: $pais->id()->toString(),
                    pais: $pais->pais(),
                ),
                createdAt: $ciutat->createdAt(),
                updatedAt: $ciutat->updatedAt(),
            );

            return new JsonResponse([
                'success' => true,
                'message' => 'Ciudad creada correctamente.',
                'errors' => [],
                'meta' => [],
                'data' => [
                    'ciutat' => $response->toArray(),
                ],
            ], 201);
        } catch (\InvalidArgumentException $exception) {
            return $this->error($exception->getMessage(), 400);
        } catch (NotFoundException $exception) {
            return $this->error($exception->getMessage(), 404);
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Error al crear la ciudad.',
                ['exception' => $exception],
            );

            return $this->error('No se ha podido crear la ciudad.', 500);
        }
    }

    /** @param array<string, string> $errors */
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
