<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Usuari;

use App\Application\Usuari\UseCase\CreateUsuariUseCase;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/usuaris/post/registre', name: 'api_usuaris_registre', methods: ['POST'])]
final class CreateUsuariController
{
    public function __construct(
        private readonly CreateUsuariUseCase $createUsuariUseCase,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->toArray();

        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';
        $nom = $data['nom'] ?? '';
        $cognom = $data['cognom'] ?? '';
        $acceptaPrivacitat = $data['acceptaPrivacitat'] ?? null;

        if (
            $acceptaPrivacitat !== true
            && $acceptaPrivacitat !== 1
            && $acceptaPrivacitat !== '1'
        ) {
            return $this->error(
                'Cal acceptar la política de privacitat.',
                400
            );
        }

        try {
            $usuari = $this->createUsuariUseCase->execute(
                email: is_string($email) ? $email : '',
                password: is_string($password) ? $password : '',
                nom: is_string($nom) ? $nom : '',
                cognom: is_string($cognom) ? $cognom : '',
                acceptaPrivacitat: true,
            );

            return new JsonResponse([
                'success' => true,
                'message' => "El Registre del nou usuari s'ha creat correctament. Ara pots fer login amb les teves dades d'usuari.",
                'errors' => [],
                'meta' => [],
                'data' => [
                    'user' => [
                        'id' => $usuari->id()->toString(),
                        'email' => $usuari->email()->value(),
                        'nom' => $usuari->nom(),
                        'cognom' => $usuari->cognom(),
                        'role' => $usuari->role()->value,
                    ],
                ],
            ], 201);
        } catch (\InvalidArgumentException $exception) {
            $message = $exception->getMessage() === 'email_duplicat'
                ? 'Aquest correu electrònic ja està registrat.'
                : $exception->getMessage();

            $errors = [];

            if ($exception->getMessage() === 'email_duplicat') {
                $errors['email'] = [
                    'label' => 'Correu electrònic',
                    'messages' => [$message],
                ];
            }

            return $this->error($message, 400, $errors);
        } catch (\Throwable $exception) {
            $this->logger->error(
                'No s\'ha pogut crear el compte.',
                ['exception' => $exception]
            );

            return $this->error(
                "No s'ha pogut crear el compte.",
                500
            );
        }
    }

    /**
     * @param array<string, array{
     *     label: string,
     *     messages: list<string>
     * }> $errors
     */
    private function error(
        string $message,
        int $statusCode,
        array $errors = [],
    ): JsonResponse {
        return new JsonResponse([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'meta' => [],
            'data' => null,
        ], $statusCode);
    }
}
