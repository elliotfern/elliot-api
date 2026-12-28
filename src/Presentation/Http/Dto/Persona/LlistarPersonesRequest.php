<?php

declare(strict_types=1);

namespace App\Presentation\Http\Dto\Persona;

use App\Domain\Persona\ValueObject\PersonaGrupId;

final readonly class LlistarPersonesRequest
{
    public function __construct(
        public int $page,
        public int $limit,
        public ?PersonaGrupId $grupId,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            page: self::intValue($data, 'page', 1),
            limit: self::intValue($data, 'limit', 20),
            grupId: self::grupIdValue($data),
        );
    }

    /** @param array<string, mixed> $data */
    private static function intValue(
        array $data,
        string $key,
        int $default,
    ): int {
        $value = $data[$key] ?? null;

        if (is_int($value)) {
            return $value;
        }

        if (is_string($value) && '' !== $value) {
            $parsed = filter_var($value, FILTER_VALIDATE_INT);

            if (false !== $parsed) {
                return $parsed;
            }
        }

        return null === $value ? $default : 0;
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function grupIdValue(array $data): ?PersonaGrupId
    {
        if (!array_key_exists('grup_id', $data)) {
            return null;
        }

        $value = $data['grup_id'];

        if (!is_string($value) || '' === trim($value)) {
            throw new \InvalidArgumentException('El identificador del grupo no es válido.');
        }

        try {
            return PersonaGrupId::fromString(trim($value));
        } catch (\InvalidArgumentException $exception) {
            throw new \InvalidArgumentException('El identificador del grupo no es un UUID válido.', previous: $exception);
        }
    }
}
