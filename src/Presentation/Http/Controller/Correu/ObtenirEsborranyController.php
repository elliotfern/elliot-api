<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Correu;

use App\Application\Correu\UseCase\ObtenirEsborranyUseCase;
use App\Domain\Correu\Entity\Esborrany;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/correu/esborrany',
    name: 'api_correu_obtenir_esborrany',
    methods: ['GET']
)]
final class ObtenirEsborranyController
{
    public function __construct(
        private readonly ObtenirEsborranyUseCase $obtenirEsborranyUseCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $uid = $request->query->getInt('uid');
        $uidValidity = $request->query->getInt('uidValidity');

        if ($uid <= 0 || $uidValidity <= 0) {
            return $this->error(
                'El identificador del borrador no es válido.',
                400
            );
        }

        try {
            $id = new IdentificadorMissatge(
                $uid,
                $uidValidity,
            );

            $esborrany = $this->obtenirEsborranyUseCase->execute($id);

            if (!$esborrany instanceof Esborrany) {
                return $this->error(
                    'El borrador no existe.',
                    404
                );
            }

            if ($esborrany->id === null) {
                throw new \UnexpectedValueException(
                    'El borrador recuperado no contiene identificador.'
                );
            }

            return new JsonResponse([
                'success' => true,
                'message' => 'Borrador obtenido correctamente.',
                'errors' => [],
                'meta' => [],
                'data' => [
                    'id' => [
                        'uid' => $esborrany->id->uid,
                        'uid_validity' => $esborrany->id->uidValidity,
                    ],
                    'destinataris' => array_map(
                        static fn($adreca): array => [
                            'nom' => $adreca->nom,
                            'email' => $adreca->email,
                        ],
                        $esborrany->destinataris,
                    ),
                    'copia' => array_map(
                        static fn($adreca): array => [
                            'nom' => $adreca->nom,
                            'email' => $adreca->email,
                        ],
                        $esborrany->copia,
                    ),
                    'copia_oculta' => array_map(
                        static fn($adreca): array => [
                            'nom' => $adreca->nom,
                            'email' => $adreca->email,
                        ],
                        $esborrany->copiaOculta,
                    ),
                    'assumpte' => $esborrany->assumpte,
                    'contingut_text' => $esborrany->contingutText,
                    'contingut_html' => $esborrany->contingutHtml,
                ],
            ]);
        } catch (\InvalidArgumentException $exception) {
            return $this->error(
                $exception->getMessage(),
                400
            );
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Error al obtener el borrador.',
                ['exception' => $exception]
            );

            return $this->error(
                'No se ha podido obtener el borrador.',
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
