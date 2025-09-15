<?php

namespace Infrastructure\Persistence\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\Grup;
use Domain\Entity\Grup as GrupDomain;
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

    public function findById(string $id): ?GrupDomain
    {
        /** @var GrupDoctrineEntity|null $e */
        $e = $this->em->getRepository(GrupDoctrineEntity::class)->find($id);
        return $e ? $this->mapToDomain($e) : null;
    }

    /** @param string[] $ids */
    public function findByIds(array $ids): array
    {
        if (empty($ids)) {
            return [];
        }

        $qb = $this->em->createQueryBuilder();
        $qb->select('g')
           ->from(GrupDoctrineEntity::class, 'g')
           ->where($qb->expr()->in('g.id', ':ids'))
           ->setParameter('ids', $ids);

        /** @var GrupDoctrineEntity[] $rows */
        $rows = $qb->getQuery()->getResult();

        return array_map([$this, 'mapToDomain'], $rows);
    }

    private function mapToDomain(GrupDoctrineEntity $e): GrupDomain
    {
        // Ajusta al constructor real de tu entidad de dominio Grup
        return new GrupDomain(
            $e->getId(),
            $e->getNomCa(),
            $e->getNomEs(),
            $e->getNomEn(),
            $e->getNomIt(),
            $e->getNomFr()
        );
    }

    
}
