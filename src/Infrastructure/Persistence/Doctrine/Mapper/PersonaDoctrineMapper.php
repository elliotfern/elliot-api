<?php
// src/Infrastructure/Persistence/Doctrine/Mapper/PersonaDoctrineMapper.php

namespace Infrastructure\Persistence\Doctrine\Mapper;

use Domain\Entity\Persona;
use Domain\Entity\Grup;
use Domain\ValueObject\PersonaId;
use Domain\ValueObject\Slug;
use Infrastructure\Persistence\Doctrine\Entity\PersonaDoctrineEntity;
use Infrastructure\Persistence\Doctrine\Entity\GrupDoctrineEntity;
use DateTimeImmutable;

class PersonaDoctrineMapper
{
    public static function toDoctrineEntity(Persona $persona, array $grupsEntities = []): PersonaDoctrineEntity
    {
        $entity = new PersonaDoctrineEntity();

        $entity->setNom($persona->getNom());
        $entity->setCognoms($persona->getCognoms());
        $entity->setSlug($persona->getSlug()->value());
        $entity->setSexe($persona->getSexe());
        $entity->setMoviment($persona->getMoviment());
        $entity->setAnyNaixement($persona->getAnyNaixement());
        $entity->setMesNaixement($persona->getMesNaixement());
        $entity->setDiaNaixement($persona->getDiaNaixement());
        $entity->setAnyDefuncio($persona->getAnyDefuncio());
        $entity->setMesDefuncio($persona->getMesDefuncio());
        $entity->setDiaDefuncio($persona->getDiaDefuncio());
        $entity->setPaisAutor($persona->getPaisAutor());
        $entity->setCiutatNaixement($persona->getCiutatNaixement());
        $entity->setCiutatDefuncio($persona->getCiutatDefuncio());
        $entity->setImg($persona->getImg());
        $entity->setWeb($persona->getWeb());
        $entity->setDescripcio($persona->getDescripcio());
        $entity->setDescripcioCast($persona->getDescripcioCast());
        $entity->setDescripcioEng($persona->getDescripcioEng());
        $entity->setDescripcioIt($persona->getDescripcioIt());
        $entity->setVisibilitat($persona->isVisible());
        $entity->setDateCreated($persona->getDateCreated());
        $entity->setDateModified($persona->getDateModified());

        foreach ($grupsEntities as $grupEntity) {
            $entity->addGrup($grupEntity);
        }

        return $entity;
    }

    public static function toDomainEntity(PersonaDoctrineEntity $entity): Persona
    {
        $id = new PersonaId($entity->getId());

        $slugString = $entity->getSlug();
        if (empty($slugString)) {
            $slugString = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $entity->getNom() ?? 'sin-slug')));
        }
        $slug = new Slug($slugString);

        $persona = new Persona(
            $id,
            $entity->getNom(),
            $entity->getCognoms(),
            $slug,
            $entity->isVisibilitat(),
            $entity->getSexe(),
            $entity->getMoviment(),
            $entity->getAnyNaixement(),
            $entity->getMesNaixement(),
            $entity->getDiaNaixement(),
            $entity->getAnyDefuncio(),
            $entity->getMesDefuncio(),
            $entity->getDiaDefuncio(),
            $entity->getPaisAutor(),
            $entity->getCiutatNaixement(),
            $entity->getCiutatDefuncio(),
            $entity->getImg(),
            $entity->getWeb(),
            $entity->getDescripcio(),
            $entity->getDescripcioCast(),
            $entity->getDescripcioEng(),
            $entity->getDescripcioIt(),
            $entity->getDateCreated(),
            $entity->getDateModified()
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
