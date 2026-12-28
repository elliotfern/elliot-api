<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Persona;

use App\Application\Persona\UseCase\LlistarPersonesUseCase;
use App\Domain\Persona\Entity\Persona;
use App\Domain\Persona\Entity\PersonaGrup;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use App\Presentation\Http\Dto\Persona\LlistarPersonesRequest;
use App\Presentation\Http\Dto\Persona\PersonaResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final readonly class LlistarPersonesController
{
    public function __construct(
        private LlistarPersonesUseCase $useCase,
        private ApiResponseFactory $responseFactory,
    ) {}

    #[Route('/api/persones', name: 'api_persones_llistar', methods: ['GET'])]
    public function __invoke(Request $request): JsonResponse
    {
        $dto = LlistarPersonesRequest::fromArray($request->query->all());

        $result = $this->useCase->execute(
            $dto->page,
            $dto->limit,
            $dto->grupId,
        );

        $persones = array_map(
            static function (Persona $persona) use ($result): array {
                $personaData = PersonaResponse::fromEntity($persona)->toArray();

                $grups = $result['grups'][$persona->id()->toString()] ?? [];

                $personaData['grups'] = array_map(
                    static fn (PersonaGrup $grup): array => [
                        'id' => $grup->id()->toString(),
                        'nom' => $grup->nom(),
                    ],
                    $grups,
                );

                return $personaData;
            },
            $result['persones'],
        );

        return $this->responseFactory->success(
            message: ApiMessages::success('list'),
            data: [
                'persones' => $persones,
            ],
            meta: [
                'pagination' => [
                    'page' => $result['page'],
                    'limit' => $result['limit'],
                    'total' => $result['total'],
                    'total_pages' => $result['total_pages'],
                ],
            ],
            httpCode: Response::HTTP_OK,
        );
    }
}
