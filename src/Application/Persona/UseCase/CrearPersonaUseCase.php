<?php

declare(strict_types=1);

namespace App\Application\Persona\UseCase;

use App\Application\Persona\Dto\CrearPersonaInput;
use App\Application\Shared\Exception\ValidationException;
use App\Application\Shared\TransactionManager;
use App\Application\Shared\UuidGenerator;
use App\Domain\Ciutat\Repository\CiutatRepository;
use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Imatge\Repository\ImatgeRepository;
use App\Domain\Imatge\ValueObject\ImatgeId;
use App\Domain\Pais\Repository\PaisRepository;
use App\Domain\Pais\ValueObject\PaisId;
use App\Domain\Persona\Entity\Persona;
use App\Domain\Persona\Enum\Sexe;
use App\Domain\Persona\Repository\PersonaGrupRepository;
use App\Domain\Persona\Repository\PersonaRepository;
use App\Domain\Persona\ValueObject\DataBiografica;
use App\Domain\Persona\ValueObject\PersonaGrupId;
use App\Domain\Persona\ValueObject\PersonaUuid;
use App\Domain\Shared\Exception\NotFoundException;

final readonly class CrearPersonaUseCase
{
    public function __construct(
        private PersonaRepository $personaRepository,
        private PersonaGrupRepository $personaGrupRepository,
        private PaisRepository $paisRepository,
        private CiutatRepository $ciutatRepository,
        private ImatgeRepository $imatgeRepository,
        private UuidGenerator $uuidGenerator,
        private TransactionManager $transactionManager,
    ) {}

    public function execute(CrearPersonaInput $input): Persona
    {
        try {
            $sexe = Sexe::from($input->sexe);

            $dataNaixement = new DataBiografica(
                $input->diaNaixement,
                $input->mesNaixement,
                $input->anyNaixement,
            );

            $dataDefuncio = new DataBiografica(
                $input->diaDefuncio,
                $input->mesDefuncio,
                $input->anyDefuncio,
            );

            $imatgeId = ImatgeId::fromString($input->imatgeId);

            $paisAutorId = null !== $input->paisAutorId
                ? PaisId::fromString($input->paisAutorId)
                : null;

            $ciutatNaixementId = null !== $input->ciutatNaixementId
                ? CiutatId::fromString($input->ciutatNaixementId)
                : null;

            $ciutatDefuncioId = null !== $input->ciutatDefuncioId
                ? CiutatId::fromString($input->ciutatDefuncioId)
                : null;

            $grupIds = array_map(
                static fn (string $id): PersonaGrupId => PersonaGrupId::fromString($id),
                array_values(array_unique($input->grupIds)),
            );
        } catch (\ValueError|\InvalidArgumentException $exception) {
            throw new ValidationException('Les dades de la persona no són vàlides.', [$exception->getMessage()]);
        }

        if (
            null !== $paisAutorId
            && null === $this->paisRepository->findById($paisAutorId)
        ) {
            throw new NotFoundException('El país indicado no existe.');
        }

        if (
            null !== $ciutatNaixementId
            && null === $this->ciutatRepository->findById($ciutatNaixementId)
        ) {
            throw new NotFoundException('La ciudad de nacimiento indicada no existe.');
        }

        if (
            null !== $ciutatDefuncioId
            && null === $this->ciutatRepository->findById($ciutatDefuncioId)
        ) {
            throw new NotFoundException('La ciudad de defunción indicada no existe.');
        }

        if (null === $this->imatgeRepository->findById($imatgeId)) {
            throw new NotFoundException('La imagen indicada no existe.');
        }

        if (!$this->personaGrupRepository->existsAll($grupIds)) {
            throw new NotFoundException('Un o més grups indicats no existeixen.');
        }

        $ara = new \DateTimeImmutable();

        $persona = new Persona(
            PersonaUuid::fromBytes(
                $this->uuidGenerator->generateBinary(),
            ),
            $input->nom,
            $input->cognoms,
            $input->slug,
            $sexe,
            $dataNaixement,
            $dataDefuncio,
            $paisAutorId,
            $imatgeId,
            $ciutatNaixementId,
            $ciutatDefuncioId,
            $input->web,
            $input->descripcio,
            $ara,
            $ara,
        );

        $this->transactionManager->beginTransaction();

        try {
            $this->personaRepository->create($persona);

            $this->personaGrupRepository->replaceForPersona(
                $persona->id(),
                $grupIds,
            );

            $this->transactionManager->commit();
        } catch (\Throwable $exception) {
            $this->transactionManager->rollBack();

            throw $exception;
        }

        return $persona;
    }
}
