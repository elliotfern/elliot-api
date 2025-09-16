<?php

namespace Application\UseCase\Pais;

use Domain\Repository\PaisRepositoryInterface;
use Domain\Entity\Pais;
use Domain\ValueObject\PaisId;
use Application\DTO\Pais\CreatePaisInput;

final class CreatePais
{
    public function __construct(private PaisRepositoryInterface $repo) {}

    public function execute(CreatePaisInput $input): Pais
    {
        $id = PaisId::generate();
        $pais = new Pais($id, $input->nomCa, $input->nomEn);
        $this->repo->add($pais);
        return $pais;
    }
}
