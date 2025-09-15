<?php

namespace Application\UseCase;

use Application\Dto\UpdatePersonaRequestDto;
use Domain\Entity\Persona;
use Domain\Repository\PersonaRepositoryInterface;
use Domain\Repository\GrupRepositoryInterface;
use Domain\ValueObject\PersonaId;
use Domain\ValueObject\Slug;

class UpdatePersonaUseCase
{
    public function __construct(
        private PersonaRepositoryInterface $personaRepository,
        private GrupRepositoryInterface $grupRepository
    ) {}

    public function execute(UpdatePersonaRequestDto $request): Persona
    {
        $existing = $this->personaRepository->findById(new PersonaId($request->id));
        if (!$existing) {
            throw new \RuntimeException('Persona not found');
        }

        // reconstruimos la entidad de dominio con datos nuevos, preservando createdAt
        $updated = new Persona(
            new PersonaId($request->id),
            $request->nom,
            $request->cognoms,
            new Slug($request->slug),
            $request->sexeId,
            $request->anyNaixement,
            $request->mesNaixement,
            $request->diaNaixement,
            $request->anyDefuncio,
            $request->mesDefuncio,
            $request->diaDefuncio,
            $request->paisAutorId,
            $request->ciutatNaixementId,
            $request->ciutatDefuncioId,
            $request->imgId,
            $request->web,
            $request->descripcio,
            $existing->getDateCreated()
        );

        // Reemplazo completo de grupos
        $grups = $this->grupRepository->findByIds($request->grupIds ?? []);
        foreach ($grups as $grup) {
            $updated->assignGrup($grup);
        }

        $this->personaRepository->save($updated);

        return $updated;
    }
}
