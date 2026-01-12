<?php

declare(strict_types=1);

namespace Application\Dto\Pais;

final class GetPaisByIdQuery
{
    public function __construct(
        public readonly string $id
    ) {}
}
