<?php
// src/Infrastructure/Persistence/Doctrine/Repository/DoctrinePersonaRepository.php

namespace Infrastructure\Persistence\Doctrine\Repository;

use Domain\Entity\Persona;
use Domain\ValueObject\PersonaId;
use Domain\ValueObject\Slug;
use Domain\Repository\PersonaRepositoryInterface;
use Infrastructure\Persistence\Doctrine\Entity\PersonaDoctrineEntity;
use Infrastructure\Persistence\Doctrine\Mapper\PersonaDoctrineMapper;
use Doctrine\ORM\EntityManagerInterface;

class DoctrinePersonaRepository implements PersonaRepositoryInterface
{
    private EntityManagerInterface $em;

    // En DoctrinePersonaRepository.php

    private function mapDoctrineEntityToDomain(PersonaDoctrineEntity $entity): Persona
    {
        return new Persona(
            new PersonaId($entity->getId()),           // Envuelves id en PersonaId
            $entity->getNom(),
            $entity->getCognoms(),
            new Slug($entity->getSlug()),              // Envuelves slug en Slug
            $entity->isVisibilitat(),                   // visibilidad como bool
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
    }



    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    public function find(string $id): ?Persona
    {
        $personaDoctrine = $this->em->getRepository(PersonaDoctrineEntity::class)->find($id);
        if (!$personaDoctrine) {
            return null;
        }

        return PersonaDoctrineMapper::toDomainEntity($personaDoctrine);
    }

    public function save(Persona $persona): void
    {
        // Obtener grupos Doctrine asociados
        $grupsEntities = [];
        foreach ($persona->getGrups() as $grup) {
            $grupEntity = $this->em->getRepository(\Infrastructure\Persistence\Doctrine\Entity\GrupDoctrineEntity::class)
                ->find($grup->getId());

            if ($grupEntity) {
                $grupsEntities[] = $grupEntity;
            }
        }

        $personaDoctrine = PersonaDoctrineMapper::toDoctrineEntity($persona, $grupsEntities);

        $this->em->persist($personaDoctrine);
        $this->em->flush();
    }

    public function remove(string $id): void
    {
        $personaDoctrine = $this->em->getRepository(PersonaDoctrineEntity::class)->find($id);
        if ($personaDoctrine) {
            $this->em->remove($personaDoctrine);
            $this->em->flush();
        }
    }

    /** @return Persona[] */
    public function findAll(): array
    {
        $personesDoctrine = $this->em->getRepository(PersonaDoctrineEntity::class)->findAll();

        return array_map(
            fn($entity) => PersonaDoctrineMapper::toDomainEntity($entity),
            $personesDoctrine
        );
    }

    public function findById(string $id): ?Persona
    {
        return $this->em->getRepository(Persona::class)->find($id);
    }

    public function findBySlug(string $slug): ?Persona
    {
        $entity = $this->em->getRepository(PersonaDoctrineEntity::class)->findOneBy(['slug' => $slug]);

        if (!$entity) {
            return null;
        }

        // Mapear la entidad Doctrine a la entidad de dominio Persona
        return $this->mapDoctrineEntityToDomain($entity);
    }
}
