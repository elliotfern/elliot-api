<?php

namespace Tests;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Doctrine\ORM\EntityManagerInterface;
use Infrastructure\Persistence\Doctrine\UserDoctrineEntity;

class UserRepositoryTest extends KernelTestCase
{
    private EntityManagerInterface $em;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->em = self::getContainer()->get(EntityManagerInterface::class);
    }

    public function testUserCanBeFoundByEmail(): void
    {
        $repo = $this->em->getRepository(UserDoctrineEntity::class);
        $user = $repo->findOneBy(['email' => 'admin@example.com']);

        $this->assertNotNull($user);
        $this->assertSame('admin@example.com', $user->getEmail());
    }
}
