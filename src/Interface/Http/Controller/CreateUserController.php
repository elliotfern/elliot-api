<?php

namespace Interface\Http\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Application\Dto\CreateUserRequestDto;
use Application\Dto\CreateUserDto;
use Application\UseCase\CreateUserUseCase;
use Infrastructure\Http\ApiResponse;
use Domain\ValueObject\Email;
use Domain\ValueObject\UserType;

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
                return ApiResponse::error('JSON no vàlid', [], 400);
            }

            // DTO de validación
            $requestDto = new CreateUserRequestDto();
            $requestDto->firstName = $data['firstName'] ?? '';
            $requestDto->lastName = $data['lastName'] ?? '';
            $requestDto->email = $data['email'] ?? '';
            $requestDto->password = $data['password'] ?? '';
            $requestDto->userType = isset($data['userType']) ? (int) $data['userType'] : 0;
            $requestDto->avatar = isset($data['avatar']) ? (int) $data['avatar'] : 0;

            // Validación
            $errors = $this->validator->validate($requestDto);
            if (count($errors) > 0) {
                $errorMessages = [];
                foreach ($errors as $error) {
                    $errorMessages[$error->getPropertyPath()] = $error->getMessage();
                }
                return ApiResponse::error("Dades no vàlides", $errorMessages, 400);
            }

            // Conversión al DTO de dominio
            $domainDto = new CreateUserDto(
                $requestDto->firstName,
                $requestDto->lastName,
                new Email($requestDto->email),
                $requestDto->password,
                UserType::from($requestDto->userType), // <-- CAMBIO AQUÍ
                $requestDto->avatar
            );

            // Caso de uso
            $user = $this->useCase->execute($domainDto);

            return ApiResponse::success("Usuari creat correctament", [
                'id' => (string) $user->getId(),
                'email' => $user->getEmail()->value(),
                'fullName' => $user->getFullName()
            ]);
        } catch (\Throwable $e) {
            return ApiResponse::error("Error intern del servidor: " . $e->getMessage(), [], 500);
        }
    }
}
