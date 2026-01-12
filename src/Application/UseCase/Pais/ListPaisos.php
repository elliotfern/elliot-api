<?php

declare(strict_types=1);

namespace Application\UseCase\Pais;

use Application\Dto\Pais\ListPaisosQuery;
use Application\Dto\Pais\ListPaisosResultDto;
use Application\Dto\Pais\PaisSummaryDto;
use Domain\Repository\PaisRepositoryInterface;
use Domain\Entity\Pais;

final class ListPaisos
{
    public function __construct(private PaisRepositoryInterface $repo) {}

    public function execute(ListPaisosQuery $query): ListPaisosResultDto
    {
        $q = $this->normalizeQ($query->q);

        /** @var Pais[] $paisos */
        $paisos = $this->repo->listAll($q);

        $items = array_map(
            static fn(Pais $p) => new PaisSummaryDto(
                id: $p->getId()->toString(),
                pais_ca: $p->getNomCa(),
                pais_en: $p->getNomEn(),
                created_at: $p->getCreatedAt()->format(DATE_ATOM),
                updated_at: $p->getUpdatedAt()->format(DATE_ATOM),
            ),
            $paisos
        );

        return new ListPaisosResultDto($items);
    }

    private function normalizeQ(?string $q): ?string
    {
        if ($q === null) {
            return null;
        }

        $q = trim($q);
        return $q === '' ? null : $q;
    }
}
