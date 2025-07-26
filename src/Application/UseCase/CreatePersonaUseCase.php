<?php

namespace App\Application\UseCase;

use App\Application\Dto\CreatePersonaRequestDto;
use App\Application\Dto\CreatePersonaResponseDto;
use App\Domain\Entity\Persona;
use App\Domain\Repository\PersonaRepositoryInterface;
use App\Domain\ValueObject\Slug;

class CreatePersonaUseCase
{
    public function __construct(private PersonaRepositoryInterface $personaRepository) {}

    public function execute(CreatePersonaRequestDto $request): CreatePersonaResponseDto
    {
        $slug = new Slug($request->slug);

        $persona = new Persona(
            null, // el ID lo genera el value object PersonaId internamente
            $request->nom,
            $request->cognoms,
            $slug,
            $request->visibilitat,
            $request->sexe,
            $request->moviment,
            $request->anyNaixement,
            $request->mesNaixement,
            $request->diaNaixement,
            $request->anyDefuncio,
            $request->mesDefuncio,
            $request->diaDefuncio,
            $request->paisAutor,
            $request->ciutatNaixement,
            $request->ciutatDefuncio,
            $request->img,
            $request->web,
            $request->descripcio,
            $request->descripcioCast,
            $request->descripcioEng,
            $request->descripcioIt
        );

        $this->personaRepository->save($persona);

        return new CreatePersonaResponseDto((string) $persona->getId());
    }
}
