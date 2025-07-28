<?php

namespace Infrastructure\Persistence\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\Grup;
use Domain\Repository\GrupRepositoryInterface;
use Infrastructure\Persistence\Doctrine\Entity\GrupDoctrineEntity;

class DoctrineGrupRepository implements GrupRepositoryInterface
{
    public function __construct(private EntityManagerInterface $em) {}

    public function findByPersonaId(string $personaId): array
    {
        $qb = $this->em->createQueryBuilder();
        $qb->select('g')
            ->from(GrupDoctrineEntity::class, 'g')
            ->join('g.personas', 'p')
            ->where('p.id = :personaId')
            ->setParameter('personaId', $personaId);

        $grups = $qb->getQuery()->getResult();

        return array_map(
            fn(GrupDoctrineEntity $g) => new Grup(
                $g->getId(),
                $g->getNomCa(),
                $g->getNomEs(),
                $g->getNomEn(),
                $g->getNomIt(),
                $g->getNomFr()
            ),
            $grups
        );
    }

    // métodos obligatorios (si tu interfaz los define)
    public function save(Grup $grup): void
    {
        // implementación futura si es necesaria
    }

    public function findById(string $id): ?Grup
    {
        $g = $this->em->getRepository(GrupDoctrineEntity::class)->find($id);
        if (!$g) {
            return null;
        }

        return new Grup(
            $g->getId(),
            $g->getNomCa(),
            $g->getNomEs(),
            $g->getNomEn(),
            $g->getNomIt(),
            $g->getNomFr()
        );
    }

    public function findAll(): array
    {
        $grups = $this->em->getRepository(GrupDoctrineEntity::class)->findAll();
        return array_map(
            fn(GrupDoctrineEntity $g) => new Grup(
                $g->getId(),
                $g->getNomCa(),
                $g->getNomEs(),
                $g->getNomEn(),
                $g->getNomIt(),
                $g->getNomFr()
            ),
            $grups
        );
    }

    public function remove(Grup $grup): void
    {
        $entity = $this->em->getRepository(GrupDoctrineEntity::class)->find($grup->getId());
        if ($entity) {
            $this->em->remove($entity);
            $this->em->flush();
        }
    }
}
