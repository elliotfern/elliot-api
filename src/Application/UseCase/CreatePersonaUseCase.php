<?php

namespace Application\UseCase;

use Application\Dto\CreatePersonaRequestDto;
use Domain\Entity\Persona;
use Domain\Entity\Grup;
use Domain\ValueObject\Slug;
use Domain\Repository\PersonaRepositoryInterface;
use Domain\Repository\GrupRepositoryInterface;

class CreatePersonaUseCase
{
    public function __construct(
        private PersonaRepositoryInterface $personaRepository,
        private GrupRepositoryInterface $grupRepository
    ) {}

    public function execute(CreatePersonaRequestDto $request): Persona
    {
        $persona = new Persona(
            null, // genera UUID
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
            $request->descripcio
        );

        // --- Asignar grupos (reemplazo completo) ---
        foreach ($request->grupIds as $grupId) {
            $grup = $this->grupRepository->findById($grupId);
            if ($grup) {
                $persona->assignGrup($grup);
            }
        }

        $this->personaRepository->save($persona);

        return $persona;
    }
}
