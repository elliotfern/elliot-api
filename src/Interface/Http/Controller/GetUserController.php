<?php
// src/Interface/Http/Controller/GetUserController.php
namespace Interface\Http\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Application\UseCase\GetUserByIdUseCase;
use Infrastructure\Http\ApiResponse;

class GetUserController
{
    public function __construct(private GetUserByIdUseCase $useCase) {}

    #[Route('/api/users/{id}', name: 'get_user_by_id', methods: ['GET'])]
    public function __invoke(string $id): JsonResponse
    {
        try {
            $userDto = $this->useCase->execute($id);

            if (!$userDto) {
                return ApiResponse::error("Usuari no trobat", [], 404);
            }

            return ApiResponse::success("Usuari obtingut correctament", $userDto);
        } catch (\Throwable $e) {
            return ApiResponse::error("Error intern del servidor: " . $e->getMessage(), [], 500);
        }
    }
}
