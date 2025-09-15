<?php

namespace Infrastructure\Persistence\Doctrine\Mapper;

use Domain\Entity\Persona;
use Domain\Entity\Grup;
use Domain\ValueObject\PersonaId;
use Domain\ValueObject\Slug;
use Infrastructure\Persistence\Doctrine\Entity\PersonaDoctrineEntity;
use Infrastructure\Persistence\Doctrine\Entity\GrupDoctrineEntity;

class PersonaDoctrineMapper
{
    /**
     * Convierte una entidad de dominio Persona a una entidad Doctrine
     *
     * @param Persona $persona
     * @param GrupDoctrineEntity[] $grupsEntities
     * @return PersonaDoctrineEntity
     */
    public static function toDoctrineEntity(Persona $persona, array $grupsEntities = []): PersonaDoctrineEntity
    {
        $entity = new PersonaDoctrineEntity();
        $entity->setId((string) $persona->getId());

        $entity->setNom($persona->getNom());
        $entity->setCognoms($persona->getCognoms());
        $entity->setSlug($persona->getSlug()->value());

        $entity->setSexeId($persona->getSexeId());
        $entity->setAnyNaixement($persona->getAnyNaixement());
        $entity->setMesNaixement($persona->getMesNaixement());
        $entity->setDiaNaixement($persona->getDiaNaixement());
        $entity->setAnyDefuncio($persona->getAnyDefuncio());
        $entity->setMesDefuncio($persona->getMesDefuncio());
        $entity->setDiaDefuncio($persona->getDiaDefuncio());

        $entity->setPaisAutorId($persona->getPaisAutorId());
        $entity->setCiutatNaixementId($persona->getCiutatNaixementId());
        $entity->setCiutatDefuncioId($persona->getCiutatDefuncioId());
        $entity->setImgId($persona->getImgId());

        $entity->setWeb($persona->getWeb());
        $entity->setDescripcio($persona->getDescripcio());

        $entity->setCreatedAt($persona->getDateCreated());
        $entity->setUpdatedAt($persona->getDateModified());

        foreach ($grupsEntities as $grupEntity) {
            $entity->addGrup($grupEntity);
        }

        return $entity;
    }

    /**
     * Convierte una entidad Doctrine a una entidad de dominio Persona
     *
     * @param PersonaDoctrineEntity $entity
     * @return Persona
     */
    public static function toDomainEntity(PersonaDoctrineEntity $entity): Persona
    {
        $slugString = $entity->getSlug() ?: strtolower(
            trim(preg_replace('/[^A-Za-z0-9]+/', '-', $entity->getNom() ?? 'sin-slug'))
        );
        $slug = new Slug($slugString);

        $persona = new Persona(
            new PersonaId($entity->getId()),
            $entity->getNom(),
            $entity->getCognoms(),
            $slug,
            $entity->getSexeId(),
            $entity->getAnyNaixement(),
            $entity->getMesNaixement(),
            $entity->getDiaNaixement(),
            $entity->getAnyDefuncio(),
            $entity->getMesDefuncio(),
            $entity->getDiaDefuncio(),
            $entity->getPaisAutorId(),
            $entity->getCiutatNaixementId(),
            $entity->getCiutatDefuncioId(),
            $entity->getImgId(),
            $entity->getWeb(),
            $entity->getDescripcio(),
            $entity->getCreatedAt(),
        );

        foreach ($entity->getGrups() as $grupEntity) {
            $persona->assignGrup(
                new Grup(
                    $grupEntity->getId(),
                    $grupEntity->getNomCa(),
                    $grupEntity->getNomEs(),
                    $grupEntity->getNomEn(),
                    $grupEntity->getNomIt(),
                    $grupEntity->getNomFr()
                )
            );
        }

        return $persona;
    }
}
