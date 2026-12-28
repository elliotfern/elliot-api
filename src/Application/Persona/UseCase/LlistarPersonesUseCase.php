<?php

declare(strict_types=1);

namespace App\Application\Persona\UseCase;

use App\Domain\Persona\Entity\Persona;
use App\Domain\Persona\Repository\PersonaRepository;

final class LlistarPersonesUseCase
{
    private const int DEFAULT_PAGE = 1;
    private const int DEFAULT_LIMIT = 20;
    private const int MAX_LIMIT = 100;

    public function __construct(
        private readonly PersonaRepository $repository,
    ) {}

    /**
     * @return array{
     *     persones: list<Persona>,
     *     page: int,
     *     limit: int,
     *     total: int,
     *     total_pages: int
     * }
     */
    public function execute(
        int $page = self::DEFAULT_PAGE,
        int $limit = self::DEFAULT_LIMIT,
    ): array {
        if ($page < 1) {
            throw new \InvalidArgumentException('El número de página ha de ser superior a cero.');
        }

        if ($limit < 1 || $limit > self::MAX_LIMIT) {
            throw new \InvalidArgumentException(sprintf('El límite de personas debe estar entre 1 y %d.', self::MAX_LIMIT));
        }

        $total = $this->repository->countAll();

        $offset = ($page - 1) * $limit;

        $persones = $this->repository->findAllPaginated(
            $limit,
            $offset,
        );

        return [
            'persones' => $persones,
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'total_pages' => (int) ceil($total / $limit),
        ];
    }
}
