<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Correu;

use App\Application\Correu\UseCase\ObtenirMissatgeUseCase;
use App\Domain\Correu\Entity\Missatge;
use App\Domain\Correu\ValueObject\AdjuntMissatge;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/correu/missatge',
    name: 'api_correu_obtenir_missatge',
    methods: ['GET']
)]
final class ObtenirMissatgeController
{
    public function __construct(
        private readonly ObtenirMissatgeUseCase $obtenirMissatgeUseCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $carpeta = $request->query->get('carpeta');
        $uid = $request->query->getInt('uid');
        $uidValidity = $request->query->getInt('uidValidity');

        if (!is_string($carpeta) || '' === trim($carpeta)) {
            return $this->error('La carpeta es obligatoria.', 400);
        }

        try {
            $id = new IdentificadorMissatge($uid, $uidValidity);

            $missatge = $this->obtenirMissatgeUseCase->execute(
                $carpeta,
                $id
            );

            if (!$missatge instanceof Missatge) {
                return $this->error('El mensaje no existe.', 404);
            }

            return new JsonResponse([
                'success' => true,
                'message' => 'Mensaje obtenido correctamente.',
                'errors' => [],
                'meta' => [],
                'data' => [
                    'id' => [
                        'uid' => $missatge->id->uid,
                        'uid_validity' => $missatge->id->uidValidity,
                    ],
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
                    'copia' => array_map(
                        static fn ($adreca): array => [
                            'nom' => $adreca->nom,
                            'email' => $adreca->email,
                        ],
                        $missatge->copia
                    ),
                    'copia_oculta' => array_map(
                        static fn ($adreca): array => [
                            'nom' => $adreca->nom,
                            'email' => $adreca->email,
                        ],
                        $missatge->copiaOculta
                    ),
                    'assumpte' => $missatge->assumpte,
                    'contingut_text' => $missatge->contingutText,
                    'contingut_html' => $missatge->contingutHtml,
                    'data' => $missatge->data->format(
                        \DateTimeInterface::ATOM
                    ),
                    'llegit' => $missatge->llegit,
                    'destacat' => $missatge->destacat,
                    'te_adjunts' => $missatge->teAdjunts,
                    'adjunts' => array_map(
                        static fn (AdjuntMissatge $adjunt): array => [
                            'identificador' => $adjunt->identificador,
                            'nom_fitxer' => $adjunt->nomFitxer,
                            'tipus_mime' => $adjunt->tipusMime,
                            'mida' => $adjunt->mida,
                            'content_id' => $adjunt->contentId,
                        ],
                        $missatge->adjunts
                    ),
                    'recursos_inline' => array_map(
                        static fn (AdjuntMissatge $recurs): array => [
                            'identificador' => $recurs->identificador,
                            'nom_fitxer' => $recurs->nomFitxer,
                            'tipus_mime' => $recurs->tipusMime,
                            'mida' => $recurs->mida,
                            'content_id' => $recurs->contentId,
                        ],
                        $missatge->recursosInline
                    ),
                    'message_id' => $missatge->messageId,
                    'in_reply_to' => $missatge->inReplyTo,
                    'referencies' => $missatge->referencies,
                ],
            ]);
        } catch (\InvalidArgumentException $exception) {
            return $this->error($exception->getMessage(), 400);
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Error al obtener el mensaje de correo.',
                ['exception' => $exception]
            );

            return $this->error(
                'No se ha podido obtener el mensaje.',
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
