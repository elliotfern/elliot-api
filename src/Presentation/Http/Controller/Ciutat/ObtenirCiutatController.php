<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Ciutat;

use App\Application\Ciutat\UseCase\ObtenirCiutatUseCase;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Shared\Exception\NotFoundException;
use App\Presentation\Http\Dto\Ciutat\CiutatResponse;
use App\Presentation\Http\Dto\Ciutat\PaisResumResponse;
use InvalidArgumentException;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;

final class ObtenirCiutatController
{
    public function __construct(
        private readonly ObtenirCiutatUseCase $useCase,
        private readonly PaisRepository $paisRepository,
        private readonly LoggerInterface $logger,
    ) {}

    #[Route(
        '/api/ciutat/{id}',
        name: 'api_ciutat_obtenir',
        methods: ['GET'],
    )]
    public function __invoke(string $id): JsonResponse
    {
        try {
            $ciutat = $this->useCase->execute($id);

            $pais = $this->paisRepository->findById($ciutat->paisId());

            if ($pais === null) {
                throw new NotFoundException('El país associat a la ciutat no existeix.');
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
                'message' => 'Ciutat obtinguda correctament.',
                'errors' => [],
                'meta' => [],
                'data' => $response->toArray(),
            ], Response::HTTP_OK);
        } catch (InvalidArgumentException $exception) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Identificador de ciutat no vàlid.',
                'errors' => [$exception->getMessage()],
                'meta' => [],
                'data' => null,
            ], Response::HTTP_BAD_REQUEST);
        } catch (NotFoundException $exception) {
            return new JsonResponse([
                'success' => false,
                'message' => $exception->getMessage(),
                'errors' => [$exception->getMessage()],
                'meta' => [],
                'data' => null,
            ], Response::HTTP_NOT_FOUND);
        } catch (Throwable $exception) {
            $this->logger->error('Error obtenint ciutat.', [
                'exception' => $exception,
                'ciutat_id' => $id,
            ]);

            return new JsonResponse([
                'success' => false,
                'message' => 'No s\'ha pogut obtenir la ciutat.',
                'errors' => [],
                'meta' => [],
                'data' => null,
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
