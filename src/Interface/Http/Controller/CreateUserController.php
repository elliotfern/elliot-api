<?php

namespace Interface\Http\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Application\Dto\CreateUserRequest;
use Application\UseCase\CreateUserUseCase;
use App\Utils\ApiResponse;

class CreateUserController
{
    public function __construct(
        private CreateUserUseCase $useCase,
        private SerializerInterface $serializer,
        private ValidatorInterface $validator
    ) {}

    #[Route('/api/users', name: 'create_user', methods: ['POST'])]
    public function __invoke(Request $request): JsonResponse
    {
        try {
            $dto = $this->serializer->deserialize($request->getContent(), CreateUserRequest::class, 'json');

            $errors = $this->validator->validate($dto);

            if (count($errors) > 0) {
                $errorMessages = [];
                foreach ($errors as $error) {
                    $errorMessages[$error->getPropertyPath()] = $error->getMessage();
                }
                return ApiResponse::error("Dades no vàlides", $errorMessages, 400);
            }

            $user = $this->useCase->execute($dto);

            return ApiResponse::success("Usuari creat correctament", [
                'id' => (string) $user->getId(),
                'email' => $user->getEmail()->value(),
                'fullName' => $user->getFullName()
            ]);
        } catch (\Throwable $e) {
            // Si quieres, guarda el log de la excepción $e->getMessage()
            return ApiResponse::error("Error intern del servidor: " . $e->getMessage(), [], 500);
        }
    }
}
