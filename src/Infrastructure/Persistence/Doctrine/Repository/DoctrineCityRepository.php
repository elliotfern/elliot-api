<?php

namespace Infrastructure\Persistence\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\City;
use Domain\Repository\CityRepositoryInterface;
use Infrastructure\Persistence\Doctrine\Entity\CityDoctrine;

class DoctrineCityRepository implements CityRepositoryInterface
{
    public function __construct(private EntityManagerInterface $em) {}

    public function find(int $id): ?City
    {
        $cityDoctrine = $this->em->getRepository(CityDoctrine::class)->find($id);

        if (!$cityDoctrine) {
            return null;
        }

        return new City(
            $cityDoctrine->getId(),
            $cityDoctrine->getCity()
        );
    }

    public function findNameById(int $id): ?string
    {
        $entity = $this->em->getRepository(CityDoctrine::class)->find($id);
        return $entity?->getCity();
    }
}
