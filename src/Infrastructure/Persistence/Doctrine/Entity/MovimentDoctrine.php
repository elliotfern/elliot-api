<?php

namespace Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: '08_aux_biblioteca_moviments')]
class MovimentDoctrine
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\Column(name: 'moviment_ca', type: 'string', length: 255)]
    private string $movimentCa;

    public function getId(): int
    {
        return $this->id;
    }

    public function getMovimentCa(): string
    {
        return $this->movimentCa;
    }
}
