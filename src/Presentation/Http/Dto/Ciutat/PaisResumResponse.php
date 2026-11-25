<?php

declare(strict_types=1);

namespace App\Presentation\Http\Dto\Ciutat;

final readonly class PaisResumResponse
{
    public function __construct(
        public string $id,
        public string $pais,
    ) {}

    /**
     * @return array{id: string, pais: string}
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'pais' => $this->pais,
        ];
    }
}
