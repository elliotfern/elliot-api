<?php
// src/Interface/Http/Controller/UpdateUserController.php

namespace Interface\Http\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Application\Dto\UpdateUserRequestDto;
use Application\UseCase\UpdateUserUseCase;
use Infrastructure\Http\ApiResponse;

class UpdateUserController
{
    public function __construct(
        private UpdateUserUseCase $useCase,
        private SerializerInterface $serializer,
        private ValidatorInterface $validator
    ) {}

    #[Route('/api/users/{id}', name: 'update_user', methods: ['PUT'])]
    public function __invoke(Request $request, string $id): JsonResponse
    {
        try {
            $dto = $this->serializer->deserialize($request->getContent(), UpdateUserRequestDto::class, 'json');

            // Inyectar el id de la URL al DTO (o valida que coincida)
            $dto->id = $id;

            $errors = $this->validator->validate($dto);
            if (count($errors) > 0) {
                $errorMessages = [];
                foreach ($errors as $error) {
                    $errorMessages[$error->getPropertyPath()] = $error->getMessage();
                }
                return ApiResponse::error("Dades no vàlides", $errorMessages, 400);
            }

            $this->useCase->execute($dto);

            return ApiResponse::success("Usuari actualitzat correctament");
        } catch (\Throwable $e) {
            // Para debugging, en desarrollo puedes loggear $e->getMessage()
            return ApiResponse::error("Error intern del servidor: " . $e->getMessage(), [], 500);
        }
    }
}
