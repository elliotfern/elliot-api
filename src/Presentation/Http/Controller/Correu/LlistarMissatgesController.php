<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Correu;

use App\Application\Correu\UseCase\LlistarMissatgesUseCase;
use App\Domain\Correu\Entity\Missatge;
use App\Domain\Correu\ValueObject\Paginacio;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/correu/missatges',
    name: 'api_correu_llistar_missatges',
    methods: ['GET']
)]
final class LlistarMissatgesController
{
    public function __construct(
        private readonly LlistarMissatgesUseCase $llistarMissatgesUseCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $carpeta = $request->query->get('carpeta');
        $limit = $request->query->getInt('limit', 50);
        $offset = $request->query->getInt('offset', 0);

        if (!is_string($carpeta) || '' === trim($carpeta)) {
            return $this->error('La carpeta es obligatoria.', 400);
        }

        try {
            $paginacio = new Paginacio($limit, $offset);

            $resultat = $this->llistarMissatgesUseCase->execute(
                $carpeta,
                $paginacio
            );

            return new JsonResponse([
                'success' => true,
                'message' => 'Mensajes obtenidos correctamente.',
                'errors' => [],
                'meta' => [
                    'carpeta' => $carpeta,
                    'limit' => $limit,
                    'offset' => $offset,
                    'resultats' => count($resultat->missatges),
                    'te_mes' => $resultat->teMes,
                ],
                'data' => [
                    'missatges' => array_map(
                        static fn (Missatge $missatge): array => [
                            'id' => $missatge->id->uid,
                            'uid_validity' => $missatge->id->uidValidity,
                            'carpeta' => $missatge->carpeta,
                            'remitent' => [
                                'nom' => $missatge->remitent->nom,
                                'email' => $missatge->remitent->email,
                            ],
                            'destinataris' => array_map(
                                static fn ($adreca): array => [
                                    'nom' => $adreca->nom,
                                    'email' => $adreca->email,
                                ],
                                $missatge->destinataris
                            ),
                            'assumpte' => $missatge->assumpte,
                            'data' => $missatge->data->format(
                                \DateTimeInterface::ATOM
                            ),
                            'llegit' => $missatge->llegit,
                            'destacat' => $missatge->destacat,
                            'te_adjunts' => $missatge->teAdjunts,
                        ],
                        $resultat->missatges
                    ),
                ],
            ]);
        } catch (\InvalidArgumentException $exception) {
            return $this->error($exception->getMessage(), 400);
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Error al listar los mensajes de correo.',
                ['exception' => $exception]
            );

            return $this->error(
                'No se han podido obtener los mensajes.',
                500
            );
        }
    }

    private function error(string $message, int $status): JsonResponse
    {
        return new JsonResponse([
            'success' => false,
            'message' => $message,
            'errors' => [],
            'meta' => [],
            'data' => null,
        ], $status);
    }
}
