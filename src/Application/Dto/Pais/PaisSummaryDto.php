<?php

declare(strict_types=1);

namespace Application\Dto\Pais;

final class PaisSummaryDto
{
    public function __construct(
        public readonly string $id,
        public readonly string $pais_ca,
        public readonly string $pais_en,
        public readonly string $created_at,
        public readonly string $updated_at,
    ) {}
}
