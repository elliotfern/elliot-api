<?php

namespace Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Doctrine\ORM\EntityManagerInterface;
use Infrastructure\Persistence\Doctrine\UserDoctrineEntity;
use Doctrine\Common\DataFixtures\Purger\ORMPurger;

class UserRepositoryTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        self::bootKernel();

        // Obtener el entity manager
        $this->entityManager = static::getContainer()->get(EntityManagerInterface::class);

        // Purgar y cargar fixtures
        $purger = new ORMPurger($this->entityManager);
        $purger->purge();

        // Cargar fixtures programáticamente
        $loader = new \Doctrine\Common\DataFixtures\Loader();
        $loader->addFixture(new \Infrastructure\Persistence\Doctrine\Fixtures\UserFixture());

        $executor = new \Doctrine\Common\DataFixtures\Executor\ORMExecutor($this->entityManager);
        $executor->execute($loader->getFixtures());
    }

    public function testUserIsLoadedFromFixtures(): void
    {
        $repo = $this->entityManager->getRepository(UserDoctrineEntity::class);
        $user = $repo->findOneBy(['email' => 'admin@example.com']);

        $this->assertNotNull($user);
        $this->assertEquals('Admin', $user->getNom());
        $this->assertEquals('User', $user->getCognom());
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        $this->entityManager->close();
    }
}
