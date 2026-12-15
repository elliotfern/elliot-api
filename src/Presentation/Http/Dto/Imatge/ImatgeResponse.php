<?php

declare(strict_types=1);

namespace App\Presentation\Http\Dto\Imatge;

use App\Domain\Imatge\Entity\Imatge;

final readonly class ImatgeResponse
{
    public function __construct(
        public string $id,
        public string $imatge,
        public string $fitxer,
        public string $extension,
        public string $tipus,
        public ?\DateTimeImmutable $dataImatge,
        public ?int $any,
        public \DateTimeImmutable $dateCreated,
        public ?\DateTimeImmutable $dateModified,
    ) {}

    public static function fromEntity(Imatge $imatge): self
    {
        return new self(
            id: $imatge->id()->toString(),
            imatge: $imatge->imatge(),
            fitxer: $imatge->fitxer(),
            extension: $imatge->extension(),
            tipus: $imatge->tipus()->value,
            dataImatge: $imatge->dataImatge(),
            any: $imatge->any(),
            dateCreated: $imatge->dateCreated(),
            dateModified: $imatge->dateModified(),
        );
    }

    /**
     * @return array{
     *     id: string,
     *     imatge: string,
     *     fitxer: string,
     *     extension: string,
     *     tipus: string,
     *     data_imatge: ?string,
     *     any: ?int,
     *     date_created: string,
     *     date_modified: ?string
     * }
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'imatge' => $this->imatge,
            'fitxer' => $this->fitxer,
            'extension' => $this->extension,
            'tipus' => $this->tipus,
            'data_imatge' => $this->dataImatge?->format('Y-m-d'),
            'any' => $this->any,
            'date_created' => $this->dateCreated->format(DATE_ATOM),
            'date_modified' => $this->dateModified?->format(DATE_ATOM),
        ];
    }
}
