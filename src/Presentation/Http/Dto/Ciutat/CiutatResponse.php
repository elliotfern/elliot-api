<?php

declare(strict_types=1);

namespace App\Presentation\Http\Dto\Ciutat;

final readonly class CiutatResponse
{
    public function __construct(
        public string $id,
        public string $ciutat,
        public string $descripcio,
        public PaisResumResponse $pais,
        public \DateTimeImmutable $createdAt,
        public \DateTimeImmutable $updatedAt,
    ) {}

    /**
     * @return array{
     *     id: string,
     *     ciutat: string,
     *     descripcio: string,
     *     pais: array{id: string, pais: string},
     *     created_at: string,
     *     updated_at: string
     * }
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'ciutat' => $this->ciutat,
            'descripcio' => $this->descripcio,
            'pais' => $this->pais->toArray(),
            'created_at' => $this->createdAt->format(DATE_ATOM),
            'updated_at' => $this->updatedAt->format(DATE_ATOM),
        ];
    }
}
