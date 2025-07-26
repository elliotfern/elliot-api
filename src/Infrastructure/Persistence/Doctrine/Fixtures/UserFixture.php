<?php

namespace Infrastructure\Persistence\Doctrine\Fixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Infrastructure\Persistence\Doctrine\Entity\UserDoctrineEntity;
use Domain\ValueObject\UserType;
use Ramsey\Uuid\Uuid;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;


class UserFixture extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $now = new \DateTimeImmutable();

        // ADMIN
        $admin = new UserDoctrineEntity();
        $admin->setId(Uuid::uuid7()->toString());
        $admin->setEmail('admin@example.com');
        $admin->setPassword(
            $this->passwordHasher->hashPassword($admin, 'admin123')
        );
        $admin->setNom('Admin');
        $admin->setCognom('User');
        $admin->setUserType(UserType::ADMIN);
        $admin->setAvatar(null);
        $admin->setDateCreated($now);
        $manager->persist($admin);

        // NORMAL
        $user = new UserDoctrineEntity();
        $user->setId(Uuid::uuid7()->toString());
        $user->setEmail('user@example.com');
        $user->setPassword(
            $this->passwordHasher->hashPassword($user, 'user123')
        );
        $user->setNom('Regular');
        $user->setCognom('User');
        $user->setUserType(UserType::USER);
        $user->setAvatar(null);
        $user->setDateCreated($now);
        $manager->persist($user);

        $manager->flush();
    }
}
