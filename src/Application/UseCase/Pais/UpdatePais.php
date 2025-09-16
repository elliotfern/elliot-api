<?php

namespace Application\UseCase\Pais;

use Domain\Repository\PaisRepositoryInterface;
use Domain\ValueObject\PaisId;
use Application\Dto\Pais\UpdatePaisInput;
use Domain\Entity\Pais;

final class UpdatePais
{
    public function __construct(private PaisRepositoryInterface $repo) {}

    public function execute(UpdatePaisInput $input): ?Pais
    {
        $id = PaisId::fromString($input->id);
        $pais = $this->repo->findById($id);
        if (!$pais) return null;

        if ($input->nomCa !== null) $pais->renameCa($input->nomCa);
        if ($input->nomEn !== null) $pais->renameEn($input->nomEn);

        $this->repo->update($pais);
        return $pais;
    }
}
