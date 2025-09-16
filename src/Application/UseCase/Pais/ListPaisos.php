<?php

namespace Application\UseCase\Pais;

use Domain\Repository\PaisRepositoryInterface;
use Application\Dto\Pais\ListPaisosQuery;

final class ListPaisos
{
    public function __construct(private PaisRepositoryInterface $repo) {}

    public function execute(ListPaisosQuery $q): array
    {
        $page = max(1, $q->page);
        $perPage = max(1, min(200, $q->perPage));
        $offset = ($page - 1) * $perPage;

        $items = $this->repo->listPaginated($q->q, $perPage, $offset);
        $total = $this->repo->countTotal($q->q);

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'pages' => (int)ceil($total / $perPage),
        ];
    }
}
