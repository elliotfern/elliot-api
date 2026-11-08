<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Correu;

use App\Application\Correu\UseCase\EnviarMissatgeUseCase;
use App\Domain\Correu\Entity\MissatgePerEnviar;
use App\Domain\Correu\ValueObject\AdrecaCorreu;
use Psr\Log\LoggerInterface;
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
    public function __construct(
        private readonly EnviarMissatgeUseCase $enviarMissatgeUseCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        try {
            $payload = json_decode(
                $request->getContent(),
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            if (!is_array($payload)) {
                return $this->error('El contenido de la petición no es válido.', 400);
            }

            $assumpte = $payload['assumpte'] ?? null;
            $contingutText = $payload['contingut_text'] ?? null;
            $contingutHtml = $payload['contingut_html'] ?? null;

            if (!is_string($assumpte) || trim($assumpte) === '') {
                return $this->error('El asunto es obligatorio.', 400);
            }

            if (
                $contingutText !== null && !is_string($contingutText)
                || $contingutHtml !== null && !is_string($contingutHtml)
            ) {
                return $this->error('El contenido del mensaje no es válido.', 400);
            }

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
            return $this->error('El JSON de la petición no es válido.', 400);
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
     * @return list<AdrecaCorreu>
     */
    private function crearAdreces(mixed $adreces, string $camp): array
    {
        if (!is_array($adreces)) {
            throw new \InvalidArgumentException(
                sprintf('El campo %s debe ser una lista de direcciones.', $camp)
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
                    sprintf('Una dirección del campo %s no es válida.', $camp)
                );
            }

            $nom = $adreca['nom'] ?? null;

            if ($nom !== null && !is_string($nom)) {
                throw new \InvalidArgumentException(
                    sprintf('El nombre de una dirección del campo %s no es válido.', $camp)
                );
            }

            $resultat[] = new AdrecaCorreu(
                email: $adreca['email'],
                nom: $nom,
            );
        }

        return $resultat;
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
