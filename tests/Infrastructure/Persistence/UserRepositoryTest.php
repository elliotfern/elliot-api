<?php

namespace Tests\Infrastructure\Persistence;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Doctrine\ORM\EntityManagerInterface;
use Infrastructure\Persistence\Doctrine\Entity\UserDoctrineEntity;
use Doctrine\Common\DataFixtures\Purger\ORMPurger;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Infrastructure\Persistence\Doctrine\Fixtures\UserFixture;

/**
 * Clase de test funcional que comprueba que los usuarios se cargan correctamente
 * desde las fixtures en la base de datos.
 */
class UserRepositoryTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;
    private UserPasswordHasherInterface $passwordHasher; // <- Añadir esto

    /**
     * Método que se ejecuta antes de cada test.
     * Inicia el kernel de Symfony y carga los datos de prueba (fixtures) en la base de datos.
     */

    protected function setUp(): void
    {
        self::bootKernel();

        $this->entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $this->passwordHasher = static::getContainer()->get(UserPasswordHasherInterface::class);

        // Cargar fixtures
        $loader = new \Doctrine\Common\DataFixtures\Loader();
        $loader->addFixture(new UserFixture($this->passwordHasher));

        $executor = new \Doctrine\Common\DataFixtures\Executor\ORMExecutor(
            $this->entityManager,
            new \Doctrine\Common\DataFixtures\Purger\ORMPurger()
        );

        $executor->purge();
        $executor->execute($loader->getFixtures());
    }

    /**
     * Verifica que los usuarios definidos en las fixtures se cargan correctamente
     * desde la base de datos.
     */
    public function testUserIsLoadedFromFixtures(): void
    {
        $repo = $this->entityManager->getRepository(UserDoctrineEntity::class);
        $user = $repo->findOneBy(['email' => 'admin@example.com']);

        $this->assertNotNull($user);
        $this->assertEquals('Admin', $user->getNom());
        $this->assertEquals('User', $user->getCognom());
    }

    /**
     * Método que se ejecuta después de cada test para limpiar recursos.
     */
    protected function tearDown(): void
    {
        parent::tearDown();
        $this->entityManager->close();
    }
}
