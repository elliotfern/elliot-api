<?php

declare(strict_types=1);

namespace App\Presentation\Http\Dto\Ciutat;

final readonly class CrearCiutatRequest
{
    public function __construct(
        public string $ciutat,
        public string $descripcio,
        public string $paisId,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            ciutat: is_string($data['ciutat'] ?? null)
                ? $data['ciutat']
                : '',
            descripcio: is_string($data['descripcio'] ?? null)
                ? $data['descripcio']
                : '',
            paisId: is_string($data['pais_id'] ?? null)
                ? $data['pais_id']
                : '',
        );
    }
}
