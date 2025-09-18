<?php

namespace Application\UseCase\Pais;

use Application\Dto\Pais\CreatePaisInput;
use Domain\Entity\Pais;
use Domain\Repository\PaisRepositoryInterface;
use Domain\ValueObject\PaisId;
// si no tienes un generador en PaisId, usa Ramsey:
use Ramsey\Uuid\Uuid;

final class CreatePais
{
    public function __construct(private PaisRepositoryInterface $repo) {}

    public function execute(CreatePaisInput $in): Pais
    {
        // Generar ID en dominio
        // Opción A: si tienes un helper en PaisId (recomendado)
        // $id = PaisId::newV7();

        // Opción B: con Ramsey directamente
        $id  = PaisId::fromString(Uuid::uuid7()->toString());

        $now = new \DateTimeImmutable('now');

        // ✅ Ahora: factoría de dominio
        $pais = Pais::create($id, $in->nomCa, $in->nomEn, $now);

        // Persistencia
        $this->repo->add($pais);

        return $pais;
    }
}
