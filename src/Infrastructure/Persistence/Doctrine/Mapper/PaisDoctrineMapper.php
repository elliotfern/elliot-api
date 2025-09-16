<?php

namespace Infrastructure\Persistence\Doctrine\Mapper;

use Domain\Entity\Pais;
use Domain\ValueObject\PaisId;
use Infrastructure\Persistence\Doctrine\Entity\PaisDoctrine;

final class PaisDoctrineMapper
{
    public static function toDomain(PaisDoctrine $e): Pais
    {
        // Doctrine ya entrega string UUID gracias a UuidBinaryType
        $id = PaisId::fromString($e->getId());
        return new Pais($id, $e->getPaisCa(), $e->getPaisEn());
    }

    public static function toDoctrine(Pais $p, ?PaisDoctrine $e = null): PaisDoctrine
    {
        $e ??= new PaisDoctrine();
        $e->setId($p->getId()->toString()); // el VO expone string UUID
        $e->setPaisCa($p->getNomCa());
        $e->setPaisEn($p->getNomEn());
        return $e;
    }
}
