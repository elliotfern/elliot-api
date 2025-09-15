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
        // Convertimos del dominio → Doctrine entity
        $entity = PersonaDoctrineMapper::toDoctrineEntity($persona);

        // Si ya existe en la DB, mergeamos para evitar duplicados
        $existing = $this->em->getRepository(PersonaDoctrineEntity::class)
            ->find($persona->getId()->value());

        if ($existing) {
            // Actualiza propiedades en la entidad ya existente
            $existing = PersonaDoctrineMapper::toDoctrineEntity($persona, $existing);
            $this->em->persist($existing);
        } else {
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
        $personaDoctrine = $this->em->getRepository(PersonaDoctrineEntity::class)->find($id);
        return $personaDoctrine ? PersonaDoctrineMapper::toDomainEntity($personaDoctrine) : null;
    }

    public function findBySlug(string $slug): ?Persona
    {
        $entity = $this->em->getRepository(PersonaDoctrineEntity::class)->findOneBy(['slug' => $slug]);
        return $entity ? PersonaDoctrineMapper::toDomainEntity($entity) : null;
    }
}
