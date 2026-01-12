<?php

declare(strict_types=1);

namespace Application\Dto\Pais;

final class ListPaisosResultDto
{
    /** @param PaisSummaryDto[] $items */
    public function __construct(
        public readonly array $items
    ) {}
}
