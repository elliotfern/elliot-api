<?php

declare(strict_types=1);

namespace App\Presentation\Http\Dto\Imatge;

use App\Domain\Imatge\Enum\ImatgeTipus;

final readonly class CrearImatgeRequest
{
    public function __construct(
        public string $imatge,
        public ImatgeTipus $tipus,
        public ?\DateTimeImmutable $dataImatge,
        public ?int $any,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $imatge = $data['imatge'] ?? null;

        if (!is_string($imatge) || '' === trim($imatge)) {
            throw new \InvalidArgumentException('El camp imatge és obligatori.');
        }

        $tipusValue = $data['tipus'] ?? null;

        if (!is_string($tipusValue)) {
            throw new \InvalidArgumentException('El camp tipus és obligatori.');
        }

        $tipus = ImatgeTipus::tryFrom($tipusValue);

        if (null === $tipus) {
            throw new \InvalidArgumentException('El tipus d’imatge indicat no és vàlid.');
        }

        $dataImatge = self::parseDataImatge(
            $data['data_imatge'] ?? null,
        );

        $any = self::parseAny(
            $data['any'] ?? null,
        );

        if (null !== $dataImatge && null !== $any) {
            throw new \InvalidArgumentException('No es poden indicar simultàniament una data i un any.');
        }

        return new self(
            imatge: trim($imatge),
            tipus: $tipus,
            dataImatge: $dataImatge,
            any: $any,
        );
    }

    private static function parseDataImatge(
        mixed $value,
    ): ?\DateTimeImmutable {
        if (null === $value || '' === $value) {
            return null;
        }

        if (!is_string($value)) {
            throw new \InvalidArgumentException('El camp data_imatge ha de tenir el format Y-m-d.');
        }

        $data = \DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $value,
        );

        $errors = \DateTimeImmutable::getLastErrors();

        if (
            false === $data
            || (
                false !== $errors
                && (
                    $errors['warning_count'] > 0
                    || $errors['error_count'] > 0
                )
            )
            || $data->format('Y-m-d') !== $value
        ) {
            throw new \InvalidArgumentException('El camp data_imatge no conté una data vàlida.');
        }

        return $data;
    }

    private static function parseAny(mixed $value): ?int
    {
        if (null === $value || '' === $value) {
            return null;
        }

        if (!is_string($value) && !is_int($value)) {
            throw new \InvalidArgumentException('El camp any ha de ser un nombre enter.');
        }

        $any = filter_var(
            $value,
            FILTER_VALIDATE_INT,
        );

        if (false === $any) {
            throw new \InvalidArgumentException('El camp any ha de ser un nombre enter vàlid.');
        }

        return $any;
    }
}
