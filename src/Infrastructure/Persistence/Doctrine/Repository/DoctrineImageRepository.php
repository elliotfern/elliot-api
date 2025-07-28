<?php

namespace Infrastructure\Persistence\Doctrine\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Domain\Entity\Image;
use Domain\Repository\ImageRepositoryInterface;
use Infrastructure\Persistence\Doctrine\Entity\ImageDoctrine;

class DoctrineImageRepository implements ImageRepositoryInterface
{
    public function __construct(private EntityManagerInterface $em) {}

    public function find(int $id): ?Image
    {
        $imageDoctrine = $this->em->getRepository(ImageDoctrine::class)->find($id);

        if (!$imageDoctrine) {
            return null;
        }

        return new Image(
            $imageDoctrine->getId(),
            $imageDoctrine->getNameImg()
        );
    }

    public function findNameById(int $id): ?string
    {
        $entity = $this->em->getRepository(ImageDoctrine::class)->find($id);
        return $entity?->getNameImg();
    }
}
