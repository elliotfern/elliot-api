<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Correu;

use App\Application\Correu\UseCase\LlistarCarpetesUseCase;
use App\Domain\Correu\Entity\Carpeta;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/correu/carpetes',
    name: 'api_correu_llistar_carpetes',
    methods: ['GET']
)]
final class LlistarCarpetesController
{
    public function __construct(
        private readonly LlistarCarpetesUseCase $llistarCarpetesUseCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(): JsonResponse
    {
        try {
            $carpetes = $this->llistarCarpetesUseCase->execute();

            return new JsonResponse([
                'success' => true,
                'message' => 'Carpetas obtenidas correctamente.',
                'errors' => [],
                'meta' => [],
                'data' => [
                    'carpetes' => array_map(
                        static fn (Carpeta $carpeta): array => [
                            'nom' => $carpeta->nom,
                            'ruta' => $carpeta->ruta,
                            'ruta_pare' => $carpeta->rutaPare,
                            'nom_visual' => $carpeta->nomVisual,
                            'tipus' => $carpeta->tipus->value,
                            'total_missatges' => $carpeta->totalMissatges,
                            'missatges_no_llegits' => $carpeta->missatgesNoLlegits,
                        ],
                        $carpetes
                    ),
                ],
            ]);
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Error al listar las carpetas de correo.',
                ['exception' => $exception]
            );

            return new JsonResponse([
                'success' => false,
                'message' => 'No se han podido obtener las carpetas.',
                'errors' => [],
                'meta' => [],
                'data' => null,
            ], 500);
        }
    }
}
