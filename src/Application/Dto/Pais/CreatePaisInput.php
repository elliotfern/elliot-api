<?php

namespace Application\Dto\Pais;

final class CreatePaisInput
{
    public function __construct(
        public string $nomCa,
        public string $nomEn
    ) {}
}
