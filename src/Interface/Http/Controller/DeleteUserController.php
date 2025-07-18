<?php

// src/Interface/Controller/DeleteUserController.php
namespace Interface\Http\Controller;

use Application\UseCase\DeleteUserUseCase;
use Infrastructure\Http\ApiResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;

class DeleteUserController
{
    public function __construct(
        private DeleteUserUseCase $useCase
    ) {}

    #[Route('/api/users/{id}', name: 'delete_user', methods: ['DELETE'])]
    public function __invoke(string $id): JsonResponse
    {
        try {
            $this->useCase->execute($id);
            return ApiResponse::success('Usuari eliminat correctament');
        } catch (\Throwable $e) {
            return ApiResponse::error('Error intern del servidor: ' . $e->getMessage(), [], 500);
        }
    }
}
