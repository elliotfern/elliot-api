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

        $this->entityManager = static::getContainer()->get(EntityManagerInterface::class);

        // Cargar fixtures
        $loader = new \Doctrine\Common\DataFixtures\Loader();
        $loader->addFixture(new \Infrastructure\Persistence\Doctrine\Fixtures\UserFixture());

        $executor = new \Doctrine\Common\DataFixtures\Executor\ORMExecutor(
            $this->entityManager,
            new \Doctrine\Common\DataFixtures\Purger\ORMPurger()
        );

        $executor->purge(); // Si quieres purgar antes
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
