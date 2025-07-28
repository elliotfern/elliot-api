<?php

namespace Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'aux_persones_genere')]
class GenderDoctrine
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\Column(name: 'genereCa', type: 'string', length: 255)]
    private string $genereCa;

    public function getId(): int
    {
        return $this->id;
    }

    public function getGenereCa(): string
    {
        return $this->genereCa;
    }
}
