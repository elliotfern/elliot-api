<?php

namespace Infrastructure\Persistence\Doctrine\Repository;

use Domain\Entity\User;
use Domain\Repository\UserRepositoryInterface;
use Domain\ValueObject\Email;
use Domain\ValueObject\UserId;
use Doctrine\ORM\EntityManagerInterface;
use Infrastructure\Persistence\Doctrine\Entity\UserDoctrineEntity;

class DoctrineUserRepository implements UserRepositoryInterface
{
    public function __construct(private EntityManagerInterface $em) {}

    public function findById(string $id): ?User
    {
        $doctrineUser = $this->em->getRepository(UserDoctrineEntity::class)->find($id);
        return $doctrineUser ? $this->mapToDomain($doctrineUser) : null;
    }

    public function findAll(): array
    {
        $users = $this->em->getRepository(UserDoctrineEntity::class)->findAll();
        return array_map([$this, 'mapToDomain'], $users);
    }

    public function findByEmail(Email $email): ?User
    {
        $doctrineUser = $this->em->getRepository(UserDoctrineEntity::class)
            ->findOneBy(['email' => $email->value()]);
        return $doctrineUser ? $this->mapToDomain($doctrineUser) : null;
    }

    public function save(User $user): void
    {
        $doctrineUser = new UserDoctrineEntity();
        $this->mapToDoctrine($user, $doctrineUser);

        $this->em->persist($doctrineUser);
        $this->em->flush();
    }

    public function update(User $user): void
    {
        $doctrineUser = $this->em->getRepository(UserDoctrineEntity::class)->find($user->getId()->value());

        if (!$doctrineUser) {
            throw new \RuntimeException("User not found in database");
        }

        $this->mapToDoctrine($user, $doctrineUser);

        $this->em->persist($doctrineUser);
        $this->em->flush();
    }

    public function delete(UserId $id): void
    {
        $user = $this->em->getRepository(UserDoctrineEntity::class)->find($id->value());
        if ($user) {
            $this->em->remove($user);
            $this->em->flush();
        }
    }

    private function mapToDomain(UserDoctrineEntity $e): User
    {
        return new User(
            new UserId($e->getId()),
            $e->getNom(),
            $e->getCognom(),
            new Email($e->getEmail()),
            $e->getPassword(),
            $e->getDateCreated(),
            $e->getUserType(),
            $e->getAvatar()
        );
    }

    private function mapToDoctrine(User $u, UserDoctrineEntity $e): void
    {
        $e->setId((string) $u->getId());
        $e->setNom($u->getFirstName());
        $e->setCognom($u->getLastName());
        $e->setEmail($u->getEmail()->value());
        $e->setPassword($u->getPasswordHash());
        $e->setDateCreated($u->getCreatedAt());
        $e->setUserType($u->getType());
        $e->setAvatar($u->getAvatar());
    }
}
