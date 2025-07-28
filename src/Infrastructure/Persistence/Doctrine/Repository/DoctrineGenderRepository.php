<?php

namespace Infrastructure\Persistence\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\Gender;
use Domain\Repository\GenderRepositoryInterface;
use Infrastructure\Persistence\Doctrine\Entity\GenderDoctrine;

class DoctrineGenderRepository implements GenderRepositoryInterface
{
    public function __construct(private EntityManagerInterface $em) {}

    public function find(int $id): ?Gender
    {
        $genderDoctrine = $this->em->getRepository(GenderDoctrine::class)->find($id);

        if (!$genderDoctrine) {
            return null;
        }

        return new Gender(
            $genderDoctrine->getId(),
            $genderDoctrine->getGenereCa()
        );
    }

    public function findNameById(int $id): ?string
    {
        $entity = $this->em->getRepository(Gender::class)->find($id);
        return $entity?->getGenereCa();
    }
}
