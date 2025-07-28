<?php

namespace Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'db_countries')]
class CountryDoctrine
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\Column(name: 'pais_cat', type: 'string', length: 255)]
    private string $paisCat;

    public function getId(): int
    {
        return $this->id;
    }

    public function getPaisCat(): string
    {
        return $this->paisCat;
    }
}
