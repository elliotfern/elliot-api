<?php

namespace Infrastructure\Persistence\Doctrine\Mapper;

use Infrastructure\Persistence\Doctrine\Entity\PaisDoctrine;
use Domain\Entity\Pais;
use Domain\ValueObject\PaisId;

final class PaisDoctrineMapper
{
    public static function toDomain(PaisDoctrine $e): Pais
    {
        return Pais::fromState(
            PaisId::fromString($e->getId()),
            $e->getPaisCa(),
            $e->getPaisEn(),
            $e->getCreatedAt(),   // \DateTimeImmutable
            $e->getUpdatedAt()    // \DateTimeImmutable
        );
    }

    // Si necesitas mapear de dominio a Doctrine:
    public static function toDoctrine(Pais $d, ?PaisDoctrine $e = null): PaisDoctrine
    {
        $e ??= new PaisDoctrine();
        $e->setId($d->getId()->toString());
        $e->setPaisCa($d->getNomCa());
        $e->setPaisEn($d->getNomEn());
        // created_at/updated_at los gestiona Doctrine via callbacks (o la BD)
        return $e;
    }
}
