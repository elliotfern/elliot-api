<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Correu;

use App\Application\Correu\UseCase\EnviarMissatgeUseCase;
use App\Domain\Correu\Entity\MissatgePerEnviar;
use App\Domain\Correu\ValueObject\AdrecaCorreu;
use App\Domain\Correu\ValueObject\AdjuntPerEnviar;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/correu/enviar',
    name: 'api_correu_enviar_missatge',
    methods: ['POST']
)]
final class EnviarMissatgeController
{
    private const MAX_ADJUNTS = 10;
    private const MAX_MIDA_ADJUNT = 10 * 1024 * 1024;
    private const MAX_MIDA_TOTAL = 25 * 1024 * 1024;

    public function __construct(
        private readonly EnviarMissatgeUseCase $enviarMissatgeUseCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        try {
            $payload = $this->obtenirPayload($request);

            if (!is_array($payload)) {
                return $this->error(
                    'El contenido de la petición no es válido.',
                    400
                );
            }

            $assumpte = $payload['assumpte'] ?? null;
            $contingutText = $payload['contingut_text'] ?? null;
            $contingutHtml = $payload['contingut_html'] ?? null;
            $inReplyTo = $payload['in_reply_to'] ?? null;
            $contingutCitatText = $payload['contingut_citat_text'] ?? null;
            $contingutCitatHtml = $payload['contingut_citat_html'] ?? null;

            if (!is_string($assumpte) || trim($assumpte) === '') {
                return $this->error('El asunto es obligatorio.', 400);
            }

            if (
                ($contingutText !== null && !is_string($contingutText))
                || ($contingutHtml !== null && !is_string($contingutHtml))
                || ($contingutCitatText !== null && !is_string($contingutCitatText))
                || ($contingutCitatHtml !== null && !is_string($contingutCitatHtml))
                || ($inReplyTo !== null && !is_string($inReplyTo))
            ) {
                return $this->error(
                    'El contenido del mensaje no es válido.',
                    400
                );
            }

            $adjunts = $this->crearAdjunts(
                $request->files->all('adjunts')
            );

            $missatge = new MissatgePerEnviar(
                destinataris: $this->crearAdreces(
                    $payload['destinataris'] ?? [],
                    'destinataris'
                ),
                assumpte: trim($assumpte),
                contingutText: $contingutText,
                contingutHtml: $contingutHtml,
                copia: $this->crearAdreces(
                    $payload['copia'] ?? [],
                    'copia'
                ),
                copiaOculta: $this->crearAdreces(
                    $payload['copia_oculta'] ?? [],
                    'copia_oculta'
                ),
                inReplyTo: $inReplyTo,
                referencies: $this->crearReferencies(
                    $payload['referencies'] ?? []
                ),
                contingutCitatText: $contingutCitatText,
                contingutCitatHtml: $contingutCitatHtml,
                adjunts: $adjunts,
            );

            $this->enviarMissatgeUseCase->execute($missatge);

            return new JsonResponse([
                'success' => true,
                'message' => 'Mensaje enviado correctamente.',
                'errors' => [],
                'meta' => [],
                'data' => null,
            ]);
        } catch (\JsonException) {
            return $this->error(
                'El JSON de la petición no es válido.',
                400
            );
        } catch (\InvalidArgumentException $exception) {
            return $this->error($exception->getMessage(), 400);
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Error al enviar el mensaje de correo.',
                ['exception' => $exception]
            );

            return $this->error(
                'No se ha podido enviar el mensaje.',
                500
            );
        }
    }

    /**
     * Obtiene los datos del mensaje.
     *
     * Admite JSON tradicional o multipart/form-data
     * con el contenido JSON en el campo "missatge".
     *
     * @return array<string, mixed>
     */
    private function obtenirPayload(Request $request): array
    {
        $contingut = $request->request->get('missatge');

        if ($contingut === null) {
            $contingut = $request->getContent();
        }

        if (!is_string($contingut) || $contingut === '') {
            throw new \InvalidArgumentException(
                'No se han recibido los datos del mensaje.'
            );
        }

        $payload = json_decode(
            $contingut,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (!is_array($payload) || array_is_list($payload)) {
            throw new \InvalidArgumentException(
                'El contenido de la petición no es válido.'
            );
        }

        return $payload;
    }

    /**
     * Convierte los archivos recibidos en objetos de dominio.
     *
     * @param array<mixed> $fitxers
     * @return list<AdjuntPerEnviar>
     */
    private function crearAdjunts(array $fitxers): array
    {
        if (count($fitxers) > self::MAX_ADJUNTS) {
            throw new \InvalidArgumentException(
                sprintf(
                    'No se pueden adjuntar más de %d archivos.',
                    self::MAX_ADJUNTS
                )
            );
        }

        $resultat = [];
        $midaTotal = 0;

        foreach ($fitxers as $fitxer) {
            if (!$fitxer instanceof UploadedFile) {
                throw new \InvalidArgumentException(
                    'Uno de los archivos adjuntos no es válido.'
                );
            }

            if (!$fitxer->isValid()) {
                throw new \InvalidArgumentException(
                    'No se ha podido recibir uno de los archivos adjuntos.'
                );
            }

            $mida = $fitxer->getSize();

            if ($mida === null || $mida > self::MAX_MIDA_ADJUNT) {
                throw new \InvalidArgumentException(
                    'Cada archivo adjunto debe ocupar como máximo 10 MB.'
                );
            }

            $midaTotal += $mida;

            if ($midaTotal > self::MAX_MIDA_TOTAL) {
                throw new \InvalidArgumentException(
                    'El tamaño total de los archivos adjuntos no puede superar los 25 MB.'
                );
            }

            $contingut = $fitxer->getContent();

            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $tipusMime = $finfo->buffer($contingut);

            if (!is_string($tipusMime) || $tipusMime === '') {
                throw new \InvalidArgumentException(
                    'No se ha podido identificar el tipo de uno de los archivos adjuntos.'
                );
            }

            $nomFitxer = str_replace(
                '\\',
                '/',
                $fitxer->getClientOriginalName()
            );

            $nomFitxer = basename($nomFitxer);

            $resultat[] = new AdjuntPerEnviar(
                nomFitxer: $nomFitxer,
                contingut: $contingut,
                tipusMime: $tipusMime,
            );
        }

        return $resultat;
    }

    /**
     * @return list<AdrecaCorreu>
     */
    private function crearAdreces(mixed $adreces, string $camp): array
    {
        if (!is_array($adreces) || !array_is_list($adreces)) {
            throw new \InvalidArgumentException(
                sprintf(
                    'El campo %s debe ser una lista de direcciones.',
                    $camp
                )
            );
        }

        $resultat = [];

        foreach ($adreces as $adreca) {
            if (
                !is_array($adreca)
                || !isset($adreca['email'])
                || !is_string($adreca['email'])
            ) {
                throw new \InvalidArgumentException(
                    sprintf(
                        'Una dirección del campo %s no es válida.',
                        $camp
                    )
                );
            }

            $nom = $adreca['nom'] ?? null;

            if ($nom !== null && !is_string($nom)) {
                throw new \InvalidArgumentException(
                    sprintf(
                        'El nombre de una dirección del campo %s no es válido.',
                        $camp
                    )
                );
            }

            $resultat[] = new AdrecaCorreu(
                email: $adreca['email'],
                nom: $nom,
            );
        }

        return $resultat;
    }

    /**
     * @return list<string>
     */
    private function crearReferencies(mixed $referencies): array
    {
        if (!is_array($referencies) || !array_is_list($referencies)) {
            throw new \InvalidArgumentException(
                'El campo referencies debe ser una lista de identificadores.'
            );
        }

        foreach ($referencies as $referencia) {
            if (!is_string($referencia)) {
                throw new \InvalidArgumentException(
                    'Una referencia del mensaje no es válida.'
                );
            }
        }

        return $referencies;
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
