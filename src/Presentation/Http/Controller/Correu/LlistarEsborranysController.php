<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Correu;

use App\Application\Correu\UseCase\LlistarEsborranysUseCase;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/correu/esborranys',
    name: 'api_correu_llistar_esborranys',
    methods: ['GET']
)]
final class LlistarEsborranysController
{
    public function __construct(
        private readonly LlistarEsborranysUseCase $llistarEsborranysUseCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(): JsonResponse
    {
        try {
            $esborranys = $this->llistarEsborranysUseCase->execute();

            return new JsonResponse([
                'success' => true,
                'message' => 'Borradores obtenidos correctamente.',
                'errors' => [],
                'meta' => [],
                'data' => [
                    'esborranys' => array_map(
                        static fn ($esborrany): array => [
                            'id' => [
                                'uid' => $esborrany->id->uid,
                                'uid_validity' => $esborrany->id->uidValidity,
                            ],
                            'destinataris' => array_map(
                                static fn ($adreca): array => [
                                    'nom' => $adreca->nom,
                                    'email' => $adreca->email,
                                ],
                                $esborrany->destinataris,
                            ),
                            'copia' => array_map(
                                static fn ($adreca): array => [
                                    'nom' => $adreca->nom,
                                    'email' => $adreca->email,
                                ],
                                $esborrany->copia,
                            ),
                            'copia_oculta' => array_map(
                                static fn ($adreca): array => [
                                    'nom' => $adreca->nom,
                                    'email' => $adreca->email,
                                ],
                                $esborrany->copiaOculta,
                            ),
                            'assumpte' => $esborrany->assumpte,
                            'contingut_text' => $esborrany->contingutText,
                            'contingut_html' => $esborrany->contingutHtml,
                        ],
                        $esborranys,
                    ),
                ],
            ]);
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Error al listar los borradores.',
                ['exception' => $exception],
            );

            return new JsonResponse([
                'success' => false,
                'message' => 'No se han podido obtener los borradores.',
                'errors' => [],
                'meta' => [],
                'data' => null,
            ], 500);
        }
    }
}
