<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Correu;

use App\Application\Correu\UseCase\GuardarEsborranyUseCase;
use App\Domain\Correu\Entity\Esborrany;
use App\Domain\Correu\ValueObject\AdrecaCorreu;
use App\Domain\Correu\ValueObject\IdentificadorMissatge;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/correu/esborrany/guardar',
    name: 'api_correu_guardar_esborrany',
    methods: ['POST']
)]
final class GuardarEsborranyController
{
    public function __construct(
        private readonly GuardarEsborranyUseCase $guardarEsborranyUseCase,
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
                return $this->error(
                    'El contenido de la petición no es válido.',
                    400
                );
            }

            $assumpte = $payload['assumpte'] ?? '';

            $contingutText = $payload['contingut_text'] ?? null;
            $contingutHtml = $payload['contingut_html'] ?? null;

            if (!is_string($assumpte)) {
                return $this->error(
                    'El asunto no es válido.',
                    400
                );
            }

            if (
                ($contingutText !== null && !is_string($contingutText))
                || ($contingutHtml !== null && !is_string($contingutHtml))
            ) {
                return $this->error(
                    'El contenido del borrador no es válido.',
                    400
                );
            }

            $esborrany = new Esborrany(
                id: $this->crearIdentificador(
                    $payload['id'] ?? null
                ),
                destinataris: $this->crearAdreces(
                    $payload['destinataris'] ?? [],
                    'destinataris'
                ),
                assumpte: $assumpte,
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

            $id = $this->guardarEsborranyUseCase->execute(
                $esborrany
            );

            return new JsonResponse([
                'success' => true,
                'message' => 'Borrador guardado correctamente.',
                'errors' => [],
                'meta' => [],
                'data' => [
                    'id' => [
                        'uid' => $id->uid,
                        'uid_validity' => $id->uidValidity,
                    ],
                ],
            ]);
        } catch (\JsonException) {
            return $this->error(
                'El JSON de la petición no es válido.',
                400
            );
        } catch (\InvalidArgumentException $exception) {
            return $this->error(
                $exception->getMessage(),
                400
            );
        } catch (\Throwable $exception) {
            $this->logger->error(
                'Error al guardar el borrador.',
                ['exception' => $exception]
            );

            return $this->error(
                'No se ha podido guardar el borrador.',
                500
            );
        }
    }

    private function crearIdentificador(
        mixed $identificador,
    ): ?IdentificadorMissatge {
        if ($identificador === null) {
            return null;
        }

        if (
            !is_array($identificador)
            || !isset($identificador['uid'], $identificador['uid_validity'])
            || !is_int($identificador['uid'])
            || !is_int($identificador['uid_validity'])
        ) {
            throw new \InvalidArgumentException(
                'El identificador del borrador no es válido.'
            );
        }

        return new IdentificadorMissatge(
            $identificador['uid'],
            $identificador['uid_validity'],
        );
    }

    /**
     * @return list<AdrecaCorreu>
     */
    private function crearAdreces(
        mixed $adreces,
        string $camp,
    ): array {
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
