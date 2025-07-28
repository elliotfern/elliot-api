<?php

namespace Infrastructure\Persistence\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Repository\CountryRepositoryInterface;
use Infrastructure\Persistence\Doctrine\Entity\CountryDoctrine;

class DoctrineCountryRepository implements CountryRepositoryInterface

{
    public function __construct(private EntityManagerInterface $em) {}

    public function findNameById(int $id): ?string
    {
        $entity = $this->em->getRepository(CountryDoctrine::class)->find($id);
        return $entity?->getPaisCat();
    }

    public function findById(int $id): ?string
    {
        $country = $this->em->getRepository(CountryDoctrine::class)->find($id);
        return $country ? $country->getPaisCat() : null;
    }
}
