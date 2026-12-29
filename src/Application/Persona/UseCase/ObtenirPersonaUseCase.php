<?php

declare(strict_types=1);

namespace App\Application\Persona\UseCase;

use App\Application\Persona\ReadModel\PersonaDetallada;
use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Ciutat\Repository\CiutatRepository;
use App\Domain\Imatge\Repository\ImatgeRepository;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Persona\Repository\PersonaGrupRepository;
use App\Domain\Persona\Repository\PersonaRepository;
use App\Domain\Shared\Exception\NotFoundException;

final readonly class ObtenirPersonaUseCase
{
    public function __construct(
        private PersonaRepository $personaRepository,
        private PersonaGrupRepository $grupRepository,
        private ImatgeRepository $imatgeRepository,
        private PaisRepository $paisRepository,
        private CiutatRepository $ciutatRepository,
    ) {}

    public function execute(string $slug): PersonaDetallada
    {
        $persona = $this->personaRepository->findBySlug($slug);

        if (null === $persona) {
            throw new NotFoundException('La persona indicada no existeix.');
        }

        $grups = $this->grupRepository->findByPersonaId($persona->id());

        $imatge = $this->imatgeRepository->findById($persona->imatgeId());

        $paisAutorId = $persona->paisAutorId();
        $paisAutor = null !== $paisAutorId
            ? $this->paisRepository->findById($paisAutorId)
            : null;

        $ciutatNaixement = $this->obtenirCiutat($persona->ciutatNaixementId());
        $paisNaixement = null !== $ciutatNaixement
            ? $this->paisRepository->findById($ciutatNaixement->paisId())
            : null;

        $ciutatDefuncio = $this->obtenirCiutat($persona->ciutatDefuncioId());
        $paisDefuncio = null !== $ciutatDefuncio
            ? $this->paisRepository->findById($ciutatDefuncio->paisId())
            : null;

        return new PersonaDetallada(
            persona: $persona,
            imatge: $imatge,
            paisAutor: $paisAutor,
            ciutatNaixement: $ciutatNaixement,
            paisNaixement: $paisNaixement,
            ciutatDefuncio: $ciutatDefuncio,
            paisDefuncio: $paisDefuncio,
            grups: $grups,
        );
    }

    private function obtenirCiutat(?\App\Domain\Ciutat\ValueObject\CiutatId $id): ?Ciutat
    {
        return null !== $id
            ? $this->ciutatRepository->findById($id)
            : null;
    }
}
