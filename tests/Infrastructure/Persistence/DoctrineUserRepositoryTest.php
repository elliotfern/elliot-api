<?php

namespace Tests\Infrastructure\Persistence;

use PHPUnit\Framework\TestCase;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Infrastructure\Persistence\Doctrine\Repository\DoctrineUserRepository;
use Infrastructure\Persistence\Doctrine\Entity\UserDoctrineEntity;
use Domain\ValueObject\UserId;
use Domain\ValueObject\Email;
use Domain\ValueObject\UserType;
use Domain\Entity\User;

class DoctrineUserRepositoryTest extends TestCase
{
    private $emMock;
    private $entityRepositoryMock;
    private DoctrineUserRepository $repository;

    protected function setUp(): void
    {
        // Crear mock del EntityManagerInterface
        $this->emMock = $this->createMock(EntityManagerInterface::class);

        // Crear mock del EntityRepository (tipo esperado en getRepository)
        $this->entityRepositoryMock = $this->createMock(EntityRepository::class);

        // Configurar el mock del EntityManager para que getRepository devuelva nuestro mock de repositorio
        $this->emMock->method('getRepository')->willReturn($this->entityRepositoryMock);

        // Instanciar nuestro repositorio con el EntityManager mockeado
        $this->repository = new DoctrineUserRepository($this->emMock);
    }

    public function testFindByIdReturnsUserDomainObject(): void
    {
        $userIdString = '019710e4-90e4-735f-896a-f9d11d7106a1';

        // Crear un mock del UserDoctrineEntity para simular lo que devuelve Doctrine
        $userDoctrineEntityMock = $this->createMock(UserDoctrineEntity::class);

        // Definir valores que devolverá el mock
        $userDoctrineEntityMock->method('getId')->willReturn($userIdString);
        $userDoctrineEntityMock->method('getNom')->willReturn('Elliot');
        $userDoctrineEntityMock->method('getCognom')->willReturn('Fernandez');
        $userDoctrineEntityMock->method('getEmail')->willReturn('elliot@hispantic.com');
        $userDoctrineEntityMock->method('getPassword')->willReturn('hashedpassword');
        $userDoctrineEntityMock->method('getDateCreated')->willReturn(new \DateTimeImmutable());
        $userDoctrineEntityMock->method('getUserType')->willReturn(UserType::from(1)); // o UserType::ADMIN() según tu impl
        $userDoctrineEntityMock->method('getAvatar')->willReturn(1);

        // Configurar el mock de EntityRepository para que find devuelva nuestro UserDoctrineEntity mock
        $this->entityRepositoryMock
            ->method('find')
            ->with($userIdString)
            ->willReturn($userDoctrineEntityMock);

        // Ejecutar el método a probar
        $user = $this->repository->findById($userIdString);

        // Assert: Verificar que obtenemos un objeto User (dominio)
        $this->assertInstanceOf(User::class, $user);

        // Comprobar algunos valores
        $this->assertEquals($userIdString, (string) $user->getId());
        $this->assertEquals('Elliot', $user->getFirstName());
        $this->assertEquals('Fernandez', $user->getLastName());
        $this->assertEquals('elliot@hispantic.com', $user->getEmail()->value());
        $this->assertEquals(1, $user->getAvatar());
    }

    public function testSavePersistsUser(): void
    {
        $userIdString = '019710e4-90e4-735f-896a-f9d11d7106a1';
        $userId = new UserId($userIdString);
        $email = new Email('elliot@hispantic.com');
        $userType = UserType::from(1);

        $user = new User(
            $userId,
            'Elliot',
            'Fernandez',
            $email,
            'hashedpassword',
            new \DateTimeImmutable(),
            $userType,
            1
        );

        // Esperamos que se llame persist() y flush() una vez cada uno
        $this->emMock->expects($this->once())->method('persist');
        $this->emMock->expects($this->once())->method('flush');

        $this->repository->save($user);
    }


    public function testUpdateExistingUser(): void
    {
        $userIdString = '019710e4-90e4-735f-896a-f9d11d7106a1';
        $userId = new UserId($userIdString);
        $email = new Email('elliot@hispantic.com');
        $userType = UserType::from(1);

        $user = new User(
            $userId,
            'Elliot',
            'Fernandez',
            $email,
            'newhashedpassword',
            new \DateTimeImmutable(),
            $userType,
            1
        );

        // Mock entity que simula la entidad Doctrine existente
        $doctrineEntityMock = $this->createMock(UserDoctrineEntity::class);

        $this->entityRepositoryMock
            ->method('find')
            ->with($userIdString)
            ->willReturn($doctrineEntityMock);

        // Esperamos que se llame persist() y flush()
        $this->emMock->expects($this->once())->method('persist');
        $this->emMock->expects($this->once())->method('flush');

        // Configuramos los setters para que se llamen al menos una vez
        $doctrineEntityMock->expects($this->once())->method('setNom')->with('Elliot');
        $doctrineEntityMock->expects($this->once())->method('setCognom')->with('Fernandez');
        $doctrineEntityMock->expects($this->once())->method('setEmail')->with('elliot@hispantic.com');
        $doctrineEntityMock->expects($this->once())->method('setPassword')->with('newhashedpassword');
        $doctrineEntityMock->expects($this->once())->method('setUserType')->with($userType);
        $doctrineEntityMock->expects($this->once())->method('setAvatar')->with(1);

        $this->repository->update($user);
    }

    public function testUpdateNonExistingUserThrowsException(): void
    {
        $userIdString = '00000000-0000-0000-0000-000000000000'; // UUID válido
        $userId = new UserId($userIdString);
        $email = new Email('test@example.com');
        $userType = UserType::from(1);

        $user = new User(
            $userId,
            'Test',
            'User',
            $email,
            'pass',
            new \DateTimeImmutable(),
            $userType,
            0
        );

        $this->entityRepositoryMock
            ->method('find')
            ->with($userIdString)
            ->willReturn(null);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('User not found in database');

        $this->repository->update($user);
    }


    public function testDeleteExistingUser(): void
    {
        $userIdString = '019710e4-90e4-735f-896a-f9d11d7106a1';
        $userId = new UserId($userIdString);

        $doctrineEntityMock = $this->createMock(UserDoctrineEntity::class);

        $this->entityRepositoryMock
            ->method('find')
            ->with($userIdString)
            ->willReturn($doctrineEntityMock);

        $this->emMock->expects($this->once())->method('remove')->with($doctrineEntityMock);
        $this->emMock->expects($this->once())->method('flush');

        $this->repository->delete($userId);
    }

    public function testDeleteNonExistingUserDoesNothing(): void
    {
        $userIdString = '00000000-0000-0000-0000-000000000000'; // UUID válido
        $userId = new UserId($userIdString);

        $this->entityRepositoryMock
            ->method('find')
            ->with($userIdString)
            ->willReturn(null);

        $this->emMock->expects($this->never())->method('remove');
        $this->emMock->expects($this->never())->method('flush');

        $this->repository->delete($userId);
    }
}
