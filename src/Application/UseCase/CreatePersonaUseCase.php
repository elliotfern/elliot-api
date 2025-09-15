<?php

namespace Application\UseCase;

use Application\Dto\CreatePersonaRequestDto;
use Domain\Entity\Persona;
use Domain\ValueObject\Slug;
use Domain\ValueObject\PersonaId;
use Domain\Repository\PersonaRepositoryInterface;

class CreatePersonaUseCase
{
    public function __construct(private PersonaRepositoryInterface $personaRepository) {}

    public function execute(CreatePersonaRequestDto $request): Persona
    {
        $persona = new Persona(
            new PersonaId(), // genera UUID v7 automáticamente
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

        $this->personaRepository->save($persona);

        return $persona;
    }
}
