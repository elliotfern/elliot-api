<?php

namespace Interface\Http\Controller;

use Application\UseCase\ListUsersUseCase;
use Application\Dto\UserDTO;
use Domain\Entity\User;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use OpenApi\Attributes as OA;

class ListUsersController
{
    public function __construct(private ListUsersUseCase $listUsersUseCase) {}

    #[Route('/api/users', name: 'list_users', methods: ['GET'])]
    #[OA\Get(
        path: '/api/users',
        summary: 'Llista tots els usuaris',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Retorna una llista d\'usuaris',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'id', type: 'string'),
                            new OA\Property(property: 'name', type: 'string'),
                            new OA\Property(property: 'email', type: 'string'),
                            new OA\Property(property: 'createdAt', type: 'string'),
                            new OA\Property(property: 'type', type: 'string'),
                        ]
                    )
                )
            )
        ]
    )]
    public function __invoke(): JsonResponse
    {
        $users = $this->listUsersUseCase->execute();

        $data = array_map(fn(User $user) => (new UserDTO($user))->toArray(), $users);

        return new JsonResponse(['data' => $data]);
    }
}
