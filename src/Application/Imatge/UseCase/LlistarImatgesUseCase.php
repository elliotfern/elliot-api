<?php

declare(strict_types=1);

namespace App\Application\Imatge\UseCase;

use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Repository\ImatgeRepository;

final class LlistarImatgesUseCase
{
    private const int DEFAULT_PAGE = 1;
    private const int DEFAULT_LIMIT = 20;
    private const int MAX_LIMIT = 100;

    public function __construct(
        private readonly ImatgeRepository $repository,
    ) {}

    /**
     * @return array{
     *     imatges: list<Imatge>,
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
            throw new \InvalidArgumentException('El número de pàgina ha de ser superior a zero.');
        }

        if ($limit < 1 || $limit > self::MAX_LIMIT) {
            throw new \InvalidArgumentException(sprintf('El límit d’imatges ha d’estar entre 1 i %d.', self::MAX_LIMIT));
        }

        $total = $this->repository->countAll();

        $offset = ($page - 1) * $limit;

        $imatges = $this->repository->findAllPaginated(
            $limit,
            $offset,
        );

        return [
            'imatges' => $imatges,
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'total_pages' => (int) ceil($total / $limit),
        ];
    }
}
