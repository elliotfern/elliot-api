<?php

namespace Infrastructure\Persistence\Doctrine\Mapper;

use Domain\Entity\Persona;
use Domain\Entity\Grup;
use Domain\ValueObject\Slug;
use Infrastructure\Persistence\Doctrine\Entity\PersonaDoctrineEntity;

class PersonaDoctrineMapper
{
    /**
     * Convierte dominio -> Doctrine entity
     * Si $entity es null, crea una nueva; si no, actualiza la existente.
     */
    public static function toDoctrineEntity(Persona $persona, ?PersonaDoctrineEntity $entity = null): PersonaDoctrineEntity
    {
        if (!$entity) {
            $entity = new PersonaDoctrineEntity();
        }

        // ID y campos simples
        $entity->setId((string) $persona->getId());
        $entity->setNom($persona->getNom());
        $entity->setCognoms($persona->getCognoms());
        $entity->setSlug($persona->getSlug()->value());

        // Fechas
        $entity->setCreatedAt($persona->getDateCreated());
        $entity->setUpdatedAt($persona->getDateModified());

        // Datos numéricos / FKs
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

        // Otros
        $entity->setWeb($persona->getWeb());
        $entity->setDescripcio($persona->getDescripcio());

        // (Opcional) Si más adelante vuelves a mapear grupos,
        // aquí los sincronizaríamos (limpiar y añadir, o diff)

        return $entity;
    }

    /**
     * Doctrine -> dominio (sin cambios respecto a lo que tenías)
     */
    public static function toDomainEntity(PersonaDoctrineEntity $entity): Persona
    {
        $slug = new Slug($entity->getSlug());

        $persona = new Persona(
            id: new \Domain\ValueObject\PersonaId($entity->getId()),
            nom: $entity->getNom(),
            cognoms: $entity->getCognoms(),
            slug: $slug,
            sexeId: $entity->getSexeId(),
            anyNaixement: $entity->getAnyNaixement(),
            mesNaixement: $entity->getMesNaixement(),
            diaNaixement: $entity->getDiaNaixement(),
            anyDefuncio: $entity->getAnyDefuncio(),
            mesDefuncio: $entity->getMesDefuncio(),
            diaDefuncio: $entity->getDiaDefuncio(),
            paisAutorId: $entity->getPaisAutorId(),
            ciutatNaixementId: $entity->getCiutatNaixementId(),
            ciutatDefuncioId: $entity->getCiutatDefuncioId(),
            imgId: $entity->getImgId(),
            web: $entity->getWeb(),
            descripcio: $entity->getDescripcio(),
            dateCreated: $entity->getCreatedAt()
        );

        // 🔁 Hidratar grupos (Doctrine -> Dominio)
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

        dump($persona->getGrups());

        return $persona;
    }
}
