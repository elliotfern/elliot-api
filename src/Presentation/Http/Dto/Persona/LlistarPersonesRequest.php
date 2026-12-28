<?php

declare(strict_types=1);

namespace App\Presentation\Http\Dto\Persona;

final readonly class LlistarPersonesRequest
{
    public function __construct(
        public int $page,
        public int $limit,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            page: self::intValue($data, 'page', 1),
            limit: self::intValue($data, 'limit', 20),
        );
    }

    /** @param array<string, mixed> $data */
    private static function intValue(array $data, string $key, int $default): int
    {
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
}
