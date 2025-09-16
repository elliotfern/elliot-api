<?php

namespace Infrastructure\Persistence\Doctrine\Mapper;

use Domain\Entity\Pais;
use Domain\ValueObject\PaisId;
use Infrastructure\Persistence\Doctrine\Entity\PaisDoctrine;
use Ramsey\Uuid\Uuid;

final class PaisDoctrineMapper
{
    public static function toDomain(PaisDoctrine $e): Pais
    {
        $id = PaisId::fromBinary($e->getIdBytes());
        return new Pais($id, $e->getPaisCa(), $e->getPaisEn());
    }

    public static function toDoctrine(Pais $p, ?PaisDoctrine $e = null): PaisDoctrine
    {
        $e ??= new PaisDoctrine();
        $e->setIdBytes((string) $p->getId()->toBinary());
        $e->setPaisCa($p->getNomCa());
        $e->setPaisEn($p->getNomEn());
        return $e;
    }
}
