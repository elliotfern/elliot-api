<?php

namespace Application\Dto\Pais;

final class ListPaisosQuery
{
    public function __construct(
        public readonly ?string $q = null
    ) {}
}
