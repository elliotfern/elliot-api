<?php

namespace Infrastructure\Persistence\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\Moviment;
use Domain\Repository\MovimentRepositoryInterface;
use Infrastructure\Persistence\Doctrine\Entity\MovimentDoctrine;

class DoctrineMovimentRepository implements MovimentRepositoryInterface
{
    public function __construct(private EntityManagerInterface $em) {}

    public function find(int $id): ?Moviment
    {
        $movimentDoctrine = $this->em->getRepository(MovimentDoctrine::class)->find($id);

        if (!$movimentDoctrine) {
            return null;
        }

        return new Moviment(
            $movimentDoctrine->getId(),
            $movimentDoctrine->getMovimentCa()
        );
    }

    public function findNameById(int $id): ?string
    {
        $entity = $this->em->getRepository(MovimentDoctrine::class)->find($id);
        return $entity?->getMovimentCa();
    }
}
