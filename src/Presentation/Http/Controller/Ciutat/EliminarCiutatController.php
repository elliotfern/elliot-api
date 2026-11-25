<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Ciutat;

use App\Application\Ciutat\UseCase\EliminarCiutatUseCase;
use App\Domain\Shared\Exception\NotFoundException;
use InvalidArgumentException;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;

final class EliminarCiutatController
{
    public function __construct(
        private readonly EliminarCiutatUseCase $useCase,
        private readonly LoggerInterface $logger,
    ) {}

    #[Route(
        '/api/ciutat/{id}',
        name: 'api_ciutat_eliminar',
        methods: ['DELETE'],
    )]
    public function __invoke(string $id): JsonResponse
    {
        try {
            $this->useCase->execute($id);

            return new JsonResponse([
                'success' => true,
                'message' => 'Ciutat eliminada correctament.',
                'errors' => [],
                'meta' => [],
                'data' => null,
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
            $this->logger->error('Error eliminant ciutat.', [
                'exception' => $exception,
                'ciutat_id' => $id,
            ]);

            return new JsonResponse([
                'success' => false,
                'message' => 'No s\'ha pogut eliminar la ciutat.',
                'errors' => [],
                'meta' => [],
                'data' => null,
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
