<?php

namespace Infrastructure\Persistence\Doctrine\Repository;

use Domain\Entity\Persona;
use Domain\Repository\PersonaRepositoryInterface;
use Infrastructure\Persistence\Doctrine\Entity\PersonaDoctrineEntity;
use Infrastructure\Persistence\Doctrine\Mapper\PersonaDoctrineMapper;
use Doctrine\ORM\EntityManagerInterface;

class DoctrinePersonaRepository implements PersonaRepositoryInterface
{
    public function __construct(private EntityManagerInterface $em) {}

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
        // Buscar existente
        $existing = $this->em->getRepository(PersonaDoctrineEntity::class)
            ->find($persona->getId()->value());

        if ($existing) {
            // Update
            PersonaDoctrineMapper::toDoctrineEntity($persona, $existing, $this->em);
            $this->em->persist($existing);
        } else {
            // Insert
            $entity = PersonaDoctrineMapper::toDoctrineEntity($persona, null, $this->em);
            $this->em->persist($entity);
        }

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

    public function findById(string $id): ?Persona
    {
        $personaDoctrine = $this->em->getRepository(PersonaDoctrineEntity::class)->find($id);
        return $personaDoctrine ? PersonaDoctrineMapper::toDomainEntity($personaDoctrine) : null;
    }

    public function findAll(): array
    {
        $qb = $this->em->createQueryBuilder();
        $qb->select('p', 'g')
            ->from(PersonaDoctrineEntity::class, 'p')
            ->leftJoin('p.grups', 'g')      // trae la colección completa
            ->addOrderBy('p.nom', 'ASC');

        /** @var PersonaDoctrineEntity[] $entities */
        $entities = $qb->getQuery()->getResult();

        return array_map([PersonaDoctrineMapper::class, 'toDomainEntity'], $entities);
    }

    public function findBySlug(string $slug): ?Persona
    {
        $qb = $this->em->createQueryBuilder();
        $qb->select('p', 'g')
            ->from(PersonaDoctrineEntity::class, 'p')
            ->leftJoin('p.grups', 'g')      // trae la colección completa
            ->where('p.slug = :slug')
            ->setParameter('slug', $slug)
            ->setMaxResults(1);

        /** @var PersonaDoctrineEntity|null $entity */
        $entity = $qb->getQuery()->getOneOrNullResult();

        return $entity ? PersonaDoctrineMapper::toDomainEntity($entity) : null;
    }
}
