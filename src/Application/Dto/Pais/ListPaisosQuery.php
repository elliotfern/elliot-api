<?php

namespace Application\Dto\Pais;

final class ListPaisosQuery
{
    public function __construct(
        public ?string $q = null,
        public int $page = 1,
        public int $perPage = 20
    ) {}
}
