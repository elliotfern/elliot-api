<?php

namespace Infrastructure\Persistence\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\Gender; // solo si tienes esta entidad dominio y quieres mapear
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

        // Si tienes la entidad dominio Gender que acepta (id, genereCa)
        return new Gender(
            $genderDoctrine->getId(),
            $genderDoctrine->getGenereCa()
        );
    }

    public function findNameById(int $id): ?string
    {
        // Cambiar aquí para usar GenderDoctrine
        $entity = $this->em->getRepository(GenderDoctrine::class)->find($id);
        return $entity?->getGenereCa();
    }
}
