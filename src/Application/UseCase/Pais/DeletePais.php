<?php

namespace Application\UseCase\Pais;

use Domain\Repository\PaisRepositoryInterface;
use Domain\ValueObject\PaisId;

final class DeletePais
{
    public function __construct(private PaisRepositoryInterface $repo) {}

    public function execute(string $uuid): bool
    {
        $id = PaisId::fromString($uuid);
        $pais = $this->repo->findById($id);
        if (!$pais) return false;

        $this->repo->delete($id);
        return true;
    }
}
