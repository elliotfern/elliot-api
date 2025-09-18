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

    /** @return ObjectRepository<PaisDoctrine> */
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
            $e = PaisDoctrineMapper::toDoctrine($pais);
            $this->em->persist($e);
        } else {
            $e->setPaisCa($pais->getNomCa());
            $e->setPaisEn($pais->getNomEn());
            // created_at / updated_at los gestiona Doctrine via callbacks en la entity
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

        /** @var PaisDoctrine[] $rows */
        $rows = $qb->getQuery()->getResult();

        return array_map(static fn(PaisDoctrine $e) => PaisDoctrineMapper::toDomain($e), $rows);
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
