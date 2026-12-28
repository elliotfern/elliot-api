<?php

declare(strict_types=1);

namespace App\Application\Persona\UseCase;

use App\Domain\Persona\Entity\PersonaGrup;
use App\Domain\Persona\Repository\PersonaGrupRepository;

final readonly class LlistarPersonaGrupsUseCase
{
    public function __construct(
        private PersonaGrupRepository $repository,
    ) {}

    /**
     * @return list<PersonaGrup>
     */
    public function execute(): array
    {
        return $this->repository->findAll();
    }
}
