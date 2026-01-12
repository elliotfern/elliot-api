<?php

declare(strict_types=1);

namespace Application\UseCase\Pais;

use Application\Dto\Pais\GetPaisByIdQuery;
use Application\Dto\Pais\GetPaisByIdResultDto;
use Application\Exception\PaisNotFoundException;
use Domain\Repository\PaisRepositoryInterface;
use Domain\ValueObject\PaisId;
use Domain\Entity\Pais;

final class GetPaisById
{
    public function __construct(private PaisRepositoryInterface $repo) {}

    public function execute(GetPaisByIdQuery $query): ?GetPaisByIdResultDto
    {
        $paisId = PaisId::fromString($query->id);

        /** @var Pais|null $pais */
        $pais = $this->repo->findById($paisId);

        if (!$pais) {
            throw new PaisNotFoundException($query->id);
        }

        return new GetPaisByIdResultDto(
            id: $pais->getId()->toString(),
            pais_ca: $pais->getNomCa(),
            pais_en: $pais->getNomEn(),
            created_at: $pais->getCreatedAt()->format(DATE_ATOM),
            updated_at: $pais->getUpdatedAt()->format(DATE_ATOM),
        );
    }
}
