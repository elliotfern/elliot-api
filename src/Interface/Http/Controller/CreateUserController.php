<?php

namespace Interface\Http\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Application\Dto\CreateUserRequestDto;
use Application\UseCase\CreateUserUseCase;
use Infrastructure\Http\ApiResponse;

class CreateUserController
{
    public function __construct(
        private CreateUserUseCase $useCase,
        private ValidatorInterface $validator
    ) {}

    #[Route('/api/users', name: 'create_user', methods: ['POST'])]
    public function __invoke(Request $request): JsonResponse
    {
        try {
            $content = $request->getContent();
            $data = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return ApiResponse::error('JSON no válido', [], 400);
            }

            $dto = new CreateUserRequestDto();
            $dto->firstName = $data['firstName'] ?? '';
            $dto->lastName = $data['lastName'] ?? '';
            $dto->email = $data['email'] ?? '';
            $dto->password = $data['password'] ?? '';
            $dto->userType = isset($data['userType']) ? (int) $data['userType'] : 0;
            $dto->avatar = isset($data['avatar']) ? (int) $data['avatar'] : 0;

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
            // Opcional: loguear $e->getMessage() para debug
            return ApiResponse::error("Error intern del servidor: " . $e->getMessage(), [], 500);
        }
    }
}
