<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Correu;

use App\Application\Correu\UseCase\ObtenirAdjuntUseCase;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/correu/adjunt',
    name: 'api_correu_obtenir_adjunt',
    methods: ['GET']
)]
final class ObtenirAdjuntController
{
    public function __construct(
        private readonly ObtenirAdjuntUseCase $obtenirAdjuntUseCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(Request $request): Response
    {
        $carpeta = $request->query->get('carpeta');
        $uid = $request->query->getInt('uid');
        $uidValidity = $request->query->getInt('uidValidity');
        $identificadorAdjunt = $request->query->get('part');
        $inline = $request->query->getBoolean('inline', false);

        if (!is_string($carpeta) || trim($carpeta) === '') {
            return $this->error('La carpeta es obligatoria.', 400);
        }

        if ($uid <= 0 || $uidValidity <= 0) {
            return $this->error(
                'El identificador del mensaje no es válido.',
                400
            );
        }

        if (
            !is_string($identificadorAdjunt)
            || trim($identificadorAdjunt) === ''
        ) {
            return $this->error(
                'El identificador del adjunto es obligatorio.',
                400
            );
        }

        try {
            $id = new IdentificadorMissatge($uid, $uidValidity);

            $adjunt = $this->obtenirAdjuntUseCase->execute(
                $carpeta,
                $id,
                $identificadorAdjunt,
                $inline,
            );

            if ($adjunt === null) {
                return $this->error(
                    'No se ha encontrado el mensaje o el adjunto.',
                    404
                );
            }

            // Para recursos inline solo permitimos imágenes.
            if (
                $inline
                && !str_starts_with(
                    strtolower($adjunt->tipusMime),
                    'image/',
                )
            ) {
                return $this->error(
                    'El recurso solicitado no es una imagen.',
                    400
                );
            }

            $nomFitxer = str_replace(
                ['/', '\\', "\r", "\n"],
                '_',
                $adjunt->nomFitxer,
            );


            $nomFitxer = str_replace(
                ['/', '\\', "\r", "\n"],
                '_',
                $adjunt->nomFitxer,
            );

            $nomFallback = iconv(
                'UTF-8',
                'ASCII//TRANSLIT//IGNORE',
                $nomFitxer,
            );

            if ($nomFallback === false || trim($nomFallback) === '') {
                $nomFallback = 'adjunto';
            }

            $disposition = HeaderUtils::makeDisposition(
                $inline
                    ? HeaderUtils::DISPOSITION_INLINE
                    : HeaderUtils::DISPOSITION_ATTACHMENT,
                $nomFitxer,
                $nomFallback,
            );


            $response = new Response($adjunt->contingut);

            $response->headers->set(
                'Content-Type',
                $adjunt->tipusMime,
            );

            $response->headers->set(
                'Content-Disposition',
                $disposition,
            );

            $response->headers->set(
                'Content-Length',
                (string) strlen($adjunt->contingut),
            );

            $response->headers->set(
                'X-Content-Type-Options',
                'nosniff',
            );

            return $response;
        } catch (\InvalidArgumentException $exception) {
            return $this->error($exception->getMessage(), 400);
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Error al descargar un adjunto de correo.',
                ['exception' => $exception]
            );

            return $this->error(
                'No se ha podido descargar el adjunto.',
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
