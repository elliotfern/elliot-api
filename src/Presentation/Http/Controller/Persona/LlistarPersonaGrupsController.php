<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller\Persona;

use App\Application\Persona\UseCase\LlistarPersonaGrupsUseCase;
use App\Domain\Persona\Entity\PersonaGrup;
use App\Infrastructure\Http\Message\ApiMessages;
use App\Infrastructure\Http\Response\ApiResponseFactory;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final readonly class LlistarPersonaGrupsController
{
    public function __construct(
        private LlistarPersonaGrupsUseCase $useCase,
        private ApiResponseFactory $responseFactory,
    ) {}

    #[Route('/api/persones/grups', name: 'api_persones_grups_llistar', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        $grups = array_map(
            static fn (PersonaGrup $grup): array => [
                'id' => $grup->id()->toString(),
                'nom' => $grup->nom(),
            ],
            $this->useCase->execute(),
        );

        return $this->responseFactory->success(
            message: ApiMessages::success('list'),
            data: [
                'grups' => $grups,
            ],
            httpCode: Response::HTTP_OK,
        );
    }
}
