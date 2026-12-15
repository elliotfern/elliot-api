<?php

declare(strict_types=1);

namespace App\Presentation\Http\Dto\Imatge;

final readonly class LlistarImatgesRequest
{
    private const int DEFAULT_PAGE = 1;
    private const int DEFAULT_LIMIT = 20;
    private const int MAX_LIMIT = 100;

    public function __construct(
        public int $page,
        public int $limit,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $page = self::parseInteger(
            $data['page'] ?? self::DEFAULT_PAGE,
            'page',
        );

        $limit = self::parseInteger(
            $data['limit'] ?? self::DEFAULT_LIMIT,
            'limit',
        );

        if ($page < 1) {
            throw new \InvalidArgumentException('El número de pàgina ha de ser superior a zero.');
        }

        if ($limit < 1 || $limit > self::MAX_LIMIT) {
            throw new \InvalidArgumentException(sprintf('El límit d’imatges ha d’estar entre 1 i %d.', self::MAX_LIMIT));
        }

        return new self(
            page: $page,
            limit: $limit,
        );
    }

    private static function parseInteger(
        mixed $value,
        string $field,
    ): int {
        if (!is_string($value) && !is_int($value)) {
            throw new \InvalidArgumentException(sprintf('El camp %s ha de ser un nombre enter.', $field));
        }

        $integer = filter_var(
            $value,
            FILTER_VALIDATE_INT,
        );

        if (false === $integer) {
            throw new \InvalidArgumentException(sprintf('El camp %s ha de ser un nombre enter vàlid.', $field));
        }

        return $integer;
    }
}
