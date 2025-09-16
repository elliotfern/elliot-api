<?php

namespace Application\UseCase\Pais;

use Domain\Repository\PaisRepositoryInterface;
use Domain\ValueObject\PaisId;
use Domain\Entity\Pais;

final class GetPaisById
{
    public function __construct(private PaisRepositoryInterface $repo) {}

    public function execute(string $uuid): ?Pais
    {
        return $this->repo->findById(PaisId::fromString($uuid));
    }
}
