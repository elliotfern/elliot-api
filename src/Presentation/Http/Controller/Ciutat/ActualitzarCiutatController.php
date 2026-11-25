<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Ciutat;

use App\Application\Ciutat\UseCase\ActualitzarCiutatUseCase;
use App\Domain\Shared\Exception\NotFoundException;
use App\Presentation\Http\Dto\Ciutat\ActualitzarCiutatRequest;
use App\Presentation\Http\Dto\Ciutat\CiutatResponse;
use App\Presentation\Http\Dto\Ciutat\PaisResumResponse;
use App\Domain\Pais\Repository\PaisRepository;
use InvalidArgumentException;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;

final class ActualitzarCiutatController
{
    public function __construct(
        private readonly ActualitzarCiutatUseCase $useCase,
        private readonly PaisRepository $paisRepository,
        private readonly LoggerInterface $logger,
    ) {}

    #[Route(
        '/api/ciutat/{id}',
        name: 'api_ciutat_actualitzar',
        methods: ['PUT'],
    )]
    public function __invoke(string $id, Request $request): JsonResponse
    {
        try {
            $dto = ActualitzarCiutatRequest::fromArray(
                $request->toArray()
            );

            $ciutat = $this->useCase->execute(
                id: $id,
                nom: $dto->ciutat,
                descripcio: $dto->descripcio,
                paisId: $dto->paisId,
            );

            $pais = $this->paisRepository->findById($ciutat->paisId());

            if ($pais === null) {
                throw new NotFoundException(
                    'El país associat a la ciutat no existeix.'
                );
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
                'message' => 'Ciutat actualitzada correctament.',
                'errors' => [],
                'meta' => [],
                'data' => $response->toArray(),
            ], Response::HTTP_OK);
        } catch (InvalidArgumentException $exception) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Les dades de la ciutat no són vàlides.',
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
            $this->logger->error('Error actualitzant ciutat.', [
                'exception' => $exception,
                'ciutat_id' => $id,
            ]);

            return new JsonResponse([
                'success' => false,
                'message' => 'No s\'ha pogut actualitzar la ciutat.',
                'errors' => [],
                'meta' => [],
                'data' => null,
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
