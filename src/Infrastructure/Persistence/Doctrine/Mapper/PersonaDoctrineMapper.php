<?php

namespace Infrastructure\Persistence\Doctrine\Mapper;

use Domain\Entity\Persona as PersonaDomain;
use Domain\Entity\Grup as GrupDomain;
use Domain\ValueObject\PersonaId;
use Domain\ValueObject\Slug;
use Infrastructure\Persistence\Doctrine\Entity\PersonaDoctrineEntity;
use Infrastructure\Persistence\Doctrine\Entity\GrupDoctrineEntity;

final class PersonaDoctrineMapper
{
    /**
     * Doctrine -> Dominio
     */
    public static function toDomainEntity(PersonaDoctrineEntity $e): PersonaDomain
    {
        $persona = new PersonaDomain(
            new PersonaId($e->getId()),
            $e->getNom(),
            $e->getCognoms(),
            new Slug($e->getSlug()),
            $e->getSexeId(),
            $e->getAnyNaixement(),
            $e->getMesNaixement(),
            $e->getDiaNaixement(),
            $e->getAnyDefuncio(),
            $e->getMesDefuncio(),
            $e->getDiaDefuncio(),
            $e->getPaisAutorId(),
            $e->getCiutatNaixementId(),
            $e->getCiutatDefuncioId(),
            $e->getImgId(),
            $e->getWeb(),
            $e->getDescripcio(),
            $e->getCreatedAt() // mantiene created_at del registro
        );

        // Mapear grupos (todos)
        foreach ($e->getGrups() as $g) {
            /** @var GrupDoctrineEntity $g */
            $persona->assignGrup(
                new GrupDomain(
                    $g->getId(),
                    $g->getNomCa(),
                    $g->getNomEs(),
                    $g->getNomEn(),
                    $g->getNomIt(),
                    $g->getNomFr()
                )
            );
        }

        // Si quieres, puedes “reflejar” el updatedAt en el dominio si lo necesitas:
        // $persona->setDateModifiedFromInfra($e->getUpdatedAt());  <-- solo si tienes método

        return $persona;
    }

    /**
     * Dominio -> Doctrine
     *
     * @param PersonaDomain $persona  Entidad de dominio
     * @param PersonaDoctrineEntity|null $existing  Entidad Doctrine existente (si estás actualizando)
     * @param GrupDoctrineEntity[] $grupEntities   Grupos (Doctrine) ya cargados y gestionados por EM
     */
    public static function toDoctrineEntity(
        PersonaDomain $persona,
        ?PersonaDoctrineEntity $existing = null,
        array $grupEntities = []
    ): PersonaDoctrineEntity {
        $entity = $existing ?? new PersonaDoctrineEntity();

        // ID: en tu Doctrine entity el id NO es generado, así que setéalo
        $entity->setId((string)$persona->getId());

        $entity
            ->setNom($persona->getNom())
            ->setCognoms($persona->getCognoms())
            ->setSlug($persona->getSlug()->value())
            ->setSexeId($persona->getSexeId())
            ->setAnyNaixement($persona->getAnyNaixement())
            ->setMesNaixement($persona->getMesNaixement())
            ->setDiaNaixement($persona->getDiaNaixement())
            ->setAnyDefuncio($persona->getAnyDefuncio())
            ->setMesDefuncio($persona->getMesDefuncio())
            ->setDiaDefuncio($persona->getDiaDefuncio())
            ->setPaisAutorId($persona->getPaisAutorId())
            ->setCiutatNaixementId($persona->getCiutatNaixementId())
            ->setCiutatDefuncioId($persona->getCiutatDefuncioId())
            ->setImgId($persona->getImgId())
            ->setWeb($persona->getWeb())
            ->setDescripcio($persona->getDescripcio())
            ->setCreatedAt($persona->getDateCreated())
            ->setUpdatedAt($persona->getDateModified()); // puede ser null

        // Reemplazo completo de grupos en Doctrine (tabla puente)
        $entity->getGrups()->clear();
        foreach ($grupEntities as $gr) {
            // $gr es un GrupDoctrineEntity gestionado por el EM
            $entity->addGrup($gr);
        }

        return $entity;
    }
}
