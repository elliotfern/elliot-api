<?php

namespace Infrastructure\Persistence\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Repository\CountryRepositoryInterface;

class DoctrineCountryRepository implements CountryRepositoryInterface
{
    public function __construct(private EntityManagerInterface $em) {}

    public function findNameById(int $id): ?string
    {
        $sql = "SELECT pais_cat FROM db_countries WHERE id = :id LIMIT 1";
        $conn = $this->em->getConnection();
        $result = $conn->fetchAssociative($sql, ['id' => $id]);

        return $result['pais_cat'] ?? null;
    }
}
