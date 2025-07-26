<?php
// src/Infrastructure/Persistence/Doctrine/Repository/DoctrinePersonaRepository.php

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Persona;
use App\Domain\Repository\PersonaRepositoryInterface;
use App\Infrastructure\Persistence\Doctrine\Entity\PersonaDoctrineEntity;
use App\Infrastructure\Persistence\Doctrine\Mapper\PersonaDoctrineMapper;
use Doctrine\ORM\EntityManagerInterface;

class DoctrinePersonaRepository implements PersonaRepositoryInterface
{
    private EntityManagerInterface $em;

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
            $grupEntity = $this->em->getRepository(\App\Infrastructure\Persistence\Doctrine\Entity\GrupDoctrineEntity::class)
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
}
