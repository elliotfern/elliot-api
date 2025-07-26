<?php
// src/Infrastructure/Persistence/Doctrine/Mapper/PersonaDoctrineMapper.php

namespace App\Infrastructure\Persistence\Doctrine\Mapper;

use App\Domain\Entity\Persona;
use App\Domain\Entity\Grup;
use App\Domain\ValueObject\PersonaId;
use App\Domain\ValueObject\Slug;
use App\Infrastructure\Persistence\Doctrine\Entity\PersonaDoctrineEntity;
use App\Infrastructure\Persistence\Doctrine\Entity\GrupDoctrineEntity;
use DateTimeImmutable;

class PersonaDoctrineMapper
{
    /**
     * Convierte entidad de dominio Persona a PersonaDoctrineEntity
     * @param Persona $persona
     * @param GrupDoctrineEntity[] $grupsEntities
     * @return PersonaDoctrineEntity
     */
    public static function toDoctrineEntity(Persona $persona, array $grupsEntities = []): PersonaDoctrineEntity
    {
        $entity = new PersonaDoctrineEntity();

        // Aquí asumimos que Doctrine gestiona el id (UUID generado automáticamente)
        // Si quieres setear manualmente el id, deberías añadir setId() en PersonaDoctrineEntity

        $entity->getNom($persona->getNom());

        // --- Otras propiedades ---
        // Tendrás que añadir aquí setters en PersonaDoctrineEntity para todas estas propiedades
        // Ejemplo:
        // $entity->setCognoms($persona->getCognoms());
        // Para simplificar, solo pongo nombre, pero debes extender con todos los campos que quieras persistir.

        // Asociar grupos Doctrine
        foreach ($grupsEntities as $grupEntity) {
            $entity->addGrup($grupEntity);
        }

        return $entity;
    }

    /**
     * Convierte PersonaDoctrineEntity a entidad de dominio Persona
     * @param PersonaDoctrineEntity $entity
     * @return Persona
     */
    public static function toDomainEntity(PersonaDoctrineEntity $entity): Persona
    {
        // Convertir id string a PersonaId (value object)
        $id = new PersonaId($entity->getId());

        // Para slug, suponemos que el DoctrineEntity tiene un campo slug string o similar.
        // Como en el ejemplo original no está, asumimos que se obtiene de otra forma o se genera.

        $slug = new Slug(''); // Aquí debes obtener el slug real o calcularlo.

        // Construir la entidad de dominio con todos los campos, ajusta según lo que guardes en Doctrine

        $persona = new Persona(
            $id,
            $entity->getNom(),
            null, // cognoms - añadir getter en DoctrineEntity si lo tienes
            $slug,
            true, // visibilitat, cambia según corresponda
            null, // sexe
            null, // moviment
            null, // anyNaixement
            null, // mesNaixement
            null, // diaNaixement
            null, // anyDefuncio
            null, // mesDefuncio
            null, // diaDefuncio
            null, // paisAutor
            null, // ciutatNaixement
            null, // ciutatDefuncio
            null, // img
            null, // web
            null, // descripcio
            null, // descripcioCast
            null, // descripcioEng
            null, // descripcioIt
            new DateTimeImmutable() // dateCreated, cambia si lo tienes en Doctrine
        );

        // Mapear grupos
        foreach ($entity->getGrups() as $grupEntity) {
            $persona->assignGrup(
                new Grup(
                    $grupEntity->getId(),
                    $grupEntity->getNomCa(),
                    $grupEntity->getNomEs(),
                    $grupEntity->getNomEn(),
                    $grupEntity->getNomIt(),
                    $grupEntity->getNomFr()
                )
            );
        }

        return $persona;
    }
}
