<?php

namespace Infrastructure\Persistence\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectRepository;
use Domain\Repository\PaisRepositoryInterface;
use Domain\Entity\Pais;
use Domain\ValueObject\PaisId;
use Infrastructure\Persistence\Doctrine\Entity\PaisDoctrine;
use Infrastructure\Persistence\Doctrine\Mapper\PaisDoctrineMapper;

final class DoctrinePaisRepository implements PaisRepositoryInterface
{
    public function __construct(private EntityManagerInterface $em) {}

    private function repo(): ObjectRepository
    {
        return $this->em->getRepository(PaisDoctrine::class);
    }

    public function add(Pais $pais): void
    {
        $e = PaisDoctrineMapper::toDoctrine($pais);
        $this->em->persist($e);
        $this->em->flush();
    }

    public function update(Pais $pais): void
    {
        /** @var PaisDoctrine|null $e */
        $e = $this->em->find(PaisDoctrine::class, $pais->getId()->toString());
        if (!$e) {
            // Si no existe, lo tratamos como add (o lanzar excepción según tu política)
            $e = PaisDoctrineMapper::toDoctrine($pais);
            $this->em->persist($e);
        } else {
            $e->setPaisCa($pais->getNomCa());
            $e->setPaisEn($pais->getNomEn());
        }
        $this->em->flush();
    }

    public function delete(PaisId $id): void
    {
        /** @var PaisDoctrine|null $e */
        $e = $this->em->find(PaisDoctrine::class, $id->toString());
        if ($e) {
            $this->em->remove($e);
            $this->em->flush();
        }
    }

    public function findById(PaisId $id): ?Pais
    {
        /** @var PaisDoctrine|null $e */
        $e = $this->em->find(PaisDoctrine::class, $id->toString());
        return $e ? PaisDoctrineMapper::toDomain($e) : null;
    }

    /** @return Pais[] */
    public function listPaginated(?string $q, int $limit, int $offset): array
    {
        $qb = $this->em->createQueryBuilder()
            ->select('p')
            ->from(PaisDoctrine::class, 'p')
            ->orderBy('p.paisCa', 'ASC')
            ->setFirstResult($offset)
            ->setMaxResults($limit);

        if ($q !== null && $q !== '') {
            $qb->andWhere('LOWER(p.paisCa) LIKE :q OR LOWER(p.paisEn) LIKE :q')
                ->setParameter('q', '%' . mb_strtolower($q) . '%');
        }

        /** @var PaisDoctrine[] $rows */
        $rows = $qb->getQuery()->getResult();

        return array_map(fn($e) => PaisDoctrineMapper::toDomain($e), $rows);
    }

    public function listAll(?string $q = null): array
    {
        $qb = $this->em->createQueryBuilder()
            ->select('p')
            ->from(PaisDoctrine::class, 'p')
            ->orderBy('p.paisCa', 'ASC');

        if ($q) {
            $qb->andWhere('LOWER(p.paisCa) LIKE :q OR LOWER(p.paisEn) LIKE :q')
                ->setParameter('q', '%' . mb_strtolower($q) . '%');
        }

        $rows = $qb->getQuery()->getResult(); // sin LIMIT/OFFSET
        return array_map(fn($e) => PaisDoctrineMapper::toDomain($e), $rows);
    }

    public function countTotal(?string $q): int
    {
        $qb = $this->em->createQueryBuilder()
            ->select('COUNT(p)')
            ->from(PaisDoctrine::class, 'p');

        if ($q !== null && $q !== '') {
            $qb->andWhere('LOWER(p.paisCa) LIKE :q OR LOWER(p.paisEn) LIKE :q')
                ->setParameter('q', '%' . mb_strtolower($q) . '%');
        }

        return (int)$qb->getQuery()->getSingleScalarResult();
    }
}
