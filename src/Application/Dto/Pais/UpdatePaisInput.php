<?php

namespace Application\Dto\Pais;

final class UpdatePaisInput
{
    public function __construct(
        public string $id,        // UUID string
        public ?string $nomCa = null,
        public ?string $nomEn = null
    ) {}
}
