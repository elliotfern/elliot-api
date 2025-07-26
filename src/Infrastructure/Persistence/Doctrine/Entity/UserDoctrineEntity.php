<?php

namespace Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;
use Domain\ValueObject\UserType;

use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

#[ORM\Entity]
#[ORM\Table(name: "db_users")]
class UserDoctrineEntity implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\Column(type: "uuid_binary", unique: true)]
    private string $id;

    #[ORM\Column(type: "string", unique: true)]
    private string $email;

    #[ORM\Column(type: "string")]
    private string $password;

    #[ORM\Column(type: "string")]
    private string $nom;

    #[ORM\Column(type: "string")]
    private string $cognom;

    #[ORM\Column(name: "userType", type: "integer", enumType: UserType::class)]
    private UserType $userType;

    #[ORM\Column(type: "integer", nullable: true)]
    private ?int $avatar = null;

    #[ORM\Column(name: "dateCreated", type: "datetime_immutable")]
    private \DateTimeImmutable $dateCreated;

    // Getters
    public function getId(): string
    {
        return $this->id;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getPassword(): string
    {
        return $this->password;
    }
    public function getNom(): string
    {
        return $this->nom;
    }
    public function getCognom(): string
    {
        return $this->cognom;
    }
    public function getUserType(): UserType
    {
        return $this->userType;
    }
    public function getAvatar(): ?int
    {
        return $this->avatar;
    }
    public function getDateCreated(): \DateTimeImmutable
    {
        return $this->dateCreated;
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    public function getRoles(): array
    {
        return match ($this->userType) {
            UserType::ADMIN => ['ROLE_ADMIN'],
            UserType::USER => ['ROLE_USER'],
        };
    }

    public function eraseCredentials(): void
    {
        // No hacemos nada aquí (Symfony lo llama después del login)
    }


    // Setters
    public function setId(string $id): void
    {
        $this->id = $id;
    }
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }
    public function setPassword(string $password): void
    {
        $this->password = $password;
    }
    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }
    public function setCognom(string $cognom): void
    {
        $this->cognom = $cognom;
    }
    public function setUserType(UserType $userType): void
    {
        $this->userType = $userType;
    }
    public function setAvatar(?int $avatar): void
    {
        $this->avatar = $avatar;
    }
    public function setDateCreated(\DateTimeImmutable $dateCreated): void
    {
        $this->dateCreated = $dateCreated;
    }
}
