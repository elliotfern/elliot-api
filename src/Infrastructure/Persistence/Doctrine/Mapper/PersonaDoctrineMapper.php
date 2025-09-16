<?php

namespace Infrastructure\Persistence\Doctrine\Mapper;

use Domain\Entity\Persona;
use Domain\Entity\Grup;
use Domain\ValueObject\PersonaId;
use Domain\ValueObject\Slug;
use Infrastructure\Persistence\Doctrine\Entity\PersonaDoctrineEntity;
use Infrastructure\Persistence\Doctrine\Entity\GrupDoctrineEntity;
use Doctrine\ORM\EntityManagerInterface;

class PersonaDoctrineMapper
{
    /**
     * Doctrine → Dominio
     */
    public static function toDomainEntity(PersonaDoctrineEntity $entity): Persona
    {
        $persona = new Persona(
            new PersonaId($entity->getId()),
            $entity->getNom(),
            $entity->getCognoms(),
            new Slug($entity->getSlug()),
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
            $entity->getCreatedAt()
        );

        foreach ($entity->getGrups() as $grupDoctrine) {
            $persona->assignGrup(
                new Grup(
                    (string) $grupDoctrine->getId(),
                    $grupDoctrine->getNomCa(),
                    $grupDoctrine->getNomEs(),
                    $grupDoctrine->getNomEn(),
                    $grupDoctrine->getNomIt(),
                    $grupDoctrine->getNomFr()
                )
            );
        }

        return $persona;
    }

    /**
     * Dominio → Doctrine
     */
    public static function toDoctrineEntity(Persona $domain, ?PersonaDoctrineEntity $existing = null, ?EntityManagerInterface $em = null): PersonaDoctrineEntity
    {
        $entity = $existing ?? new PersonaDoctrineEntity();

        $entity->setId($domain->getId()->value());
        $entity->setNom($domain->getNom());
        $entity->setCognoms($domain->getCognoms());
        $entity->setSlug($domain->getSlug()->value());
        $entity->setSexeId($domain->getSexeId());
        $entity->setAnyNaixement($domain->getAnyNaixement());
        $entity->setMesNaixement($domain->getMesNaixement());
        $entity->setDiaNaixement($domain->getDiaNaixement());
        $entity->setAnyDefuncio($domain->getAnyDefuncio());
        $entity->setMesDefuncio($domain->getMesDefuncio());
        $entity->setDiaDefuncio($domain->getDiaDefuncio());
        $entity->setPaisAutorId($domain->getPaisAutorId());
        $entity->setCiutatNaixementId($domain->getCiutatNaixementId());
        $entity->setCiutatDefuncioId($domain->getCiutatDefuncioId());
        $entity->setImgId($domain->getImgId());
        $entity->setWeb($domain->getWeb());
        $entity->setDescripcio($domain->getDescripcio());
        $entity->setCreatedAt($domain->getDateCreated());
        $entity->setUpdatedAt($domain->getDateModified());

        // --- reemplazo completo de grupos ---
        $entity->getGrups()->clear();

        foreach ($domain->getGrups() as $grupDomain) {
            if ($em) {
                $grupDoctrine = $em->getRepository(GrupDoctrineEntity::class)->find($grupDomain->getId());
                if ($grupDoctrine) {
                    $entity->addGrup($grupDoctrine);
                }
            }
        }

        return $entity;
    }
}
