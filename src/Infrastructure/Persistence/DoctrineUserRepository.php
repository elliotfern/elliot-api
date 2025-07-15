<?php

namespace Infrastructure\Persistence;

use Domain\Entity\User;
use Domain\Repository\UserRepositoryInterface;
use Domain\ValueObject\Email;
use Domain\ValueObject\UserId;
use Doctrine\ORM\EntityManagerInterface;
use Infrastructure\Persistence\Doctrine\UserDoctrineEntity;

class DoctrineUserRepository implements UserRepositoryInterface
{
    public function __construct(private EntityManagerInterface $em) {}

    public function findById(UserId $id): ?User
    {
        $doctrineUser = $this->em->getRepository(UserDoctrineEntity::class)->find($id->value());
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
        $doctrineUser = $this->mapToDoctrine($user);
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
            new UserId($e->getId()),          // Correcto: getter para obtener id
            $e->getNom(),                     // Correcto: getter para obtener nombre
            new Email($e->getEmail()),        // Correcto: getter para obtener email
            $e->getPassword(),                // CORRECCIÓN: Usar getPassword() no getPasswordHash(), que debe coincidir con tu entidad Doctrine
            $e->getDateCreated(),             // CORRECCIÓN: Usar getDateCreated() no getCreatedAt(), que debe coincidir con el campo
            $e->getUserType()
        );
    }

    private function mapToDoctrine(User $u): UserDoctrineEntity
    {
        $e = new UserDoctrineEntity();
        $e->setId((string)$u->getId());             // setter correcto para id
        $e->setNom($u->getName());                   // setter correcto para nombre
        $e->setEmail($u->getEmail()->value());       // setter correcto para email
        $e->setPassword($u->getPasswordHash());      // setter correcto para password (ajustado a propiedad password)
        $e->setDateCreated($u->getCreatedAt());      // setter correcto para fecha creada
        $e->setUserType($u->getType());               // setter correcto para userType (según propiedad UserType)
        return $e;
    }
}
