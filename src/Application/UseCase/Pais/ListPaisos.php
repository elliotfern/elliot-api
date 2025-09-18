<?php

namespace Application\UseCase\Pais;

use Domain\Repository\PaisRepositoryInterface;
use Application\Dto\Pais\ListPaisosQuery;

final class ListPaisos
{
    public function __construct(private PaisRepositoryInterface $repo) {}

    /** @return \Domain\Entity\Pais[] */
    public function execute(ListPaisosQuery $query): array
    {
        return $this->repo->listAll($query->q);
    }
}
