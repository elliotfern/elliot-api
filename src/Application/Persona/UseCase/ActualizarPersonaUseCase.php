<?php

declare(strict_types=1);

namespace App\Application\Persona\UseCase;

use App\Application\Persona\Dto\ActualizarPersonaInput;
use App\Application\Shared\Exception\ValidationException;
use App\Application\Shared\TransactionManager;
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

final readonly class ActualizarPersonaUseCase
{
    public function __construct(
        private PersonaRepository $personaRepository,
        private PersonaGrupRepository $personaGrupRepository,
        private PaisRepository $paisRepository,
        private CiutatRepository $ciutatRepository,
        private ImatgeRepository $imatgeRepository,
        private TransactionManager $transactionManager,
    ) {}

    public function execute(
        string $id,
        ActualizarPersonaInput $input,
    ): Persona {
        try {
            $personaId = PersonaUuid::fromString($id);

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

            $grupIds = null !== $input->grupIds
                ? array_map(
                    static fn (string $grupId): PersonaGrupId => PersonaGrupId::fromString($grupId),
                    array_values(array_unique($input->grupIds)),
                )
                : null;
        } catch (\ValueError|\InvalidArgumentException $exception) {
            throw new ValidationException('Les dades de la persona no són vàlides.', [$exception->getMessage()]);
        }

        $persona = $this->personaRepository->findById($personaId);

        if (null === $persona) {
            throw new NotFoundException('La persona indicada no existe.');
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

        if (
            null !== $grupIds
            && !$this->personaGrupRepository->existsAll($grupIds)
        ) {
            throw new NotFoundException('Un o més grups indicats no existeixen.');
        }

        $persona->changeNom($input->nom);
        $persona->changeCognoms($input->cognoms);
        $persona->changeSlug($input->slug);
        $persona->changeSexe($sexe);
        $persona->changeDataNaixement($dataNaixement);
        $persona->changeDataDefuncio($dataDefuncio);
        $persona->changePaisAutorId($paisAutorId);
        $persona->changeImatgeId($imatgeId);
        $persona->changeCiutatNaixementId($ciutatNaixementId);
        $persona->changeCiutatDefuncioId($ciutatDefuncioId);
        $persona->changeWeb($input->web);
        $persona->changeDescripcio($input->descripcio);

        $this->transactionManager->beginTransaction();

        try {
            $this->personaRepository->update($persona);

            if (null !== $grupIds) {
                $this->personaGrupRepository->replaceForPersona(
                    $personaId,
                    $grupIds,
                );
            }

            $this->transactionManager->commit();
        } catch (\Throwable $exception) {
            $this->transactionManager->rollBack();

            throw $exception;
        }

        return $persona;
    }
}
