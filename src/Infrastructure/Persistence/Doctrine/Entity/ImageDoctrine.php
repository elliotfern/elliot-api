<?php

namespace Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'db_img')]
class ImageDoctrine
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\Column(name: 'nameImg', type: 'string', length: 255)]
    private string $nameImg;

    public function getId(): int
    {
        return $this->id;
    }

    public function getNameImg(): string
    {
        return $this->nameImg;
    }
}
