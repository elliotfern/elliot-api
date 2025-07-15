<?php

namespace Infrastructure\Persistence\Doctrine\Type;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;
use Ramsey\Uuid\Uuid;
use Ramsey\Uuid\Exception\InvalidUuidStringException;

class UuidBinaryType extends Type
{
    public const NAME = 'uuid_binary';

    public function getName(): string
    {
        return self::NAME;
    }

    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return 'BINARY(16)';
    }

    /**
     * Convierte el valor PHP (string UUID) a valor DB (binario)
     */
    public function convertToDatabaseValue($value, AbstractPlatform $platform): ?string
    {
        if ($value === null) {
            return null;
        }

        if (!is_string($value)) {
            throw new \InvalidArgumentException('Expected a string UUID.');
        }

        try {
            return Uuid::fromString($value)->getBytes();
        } catch (InvalidUuidStringException $e) {
            throw new \InvalidArgumentException('Invalid UUID string: ' . $value);
        }
    }

    /**
     * Convierte el valor DB (binario) a valor PHP (string UUID)
     */
    public function convertToPHPValue($value, AbstractPlatform $platform): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_string($value) && strlen($value) === 16) {
            return Uuid::fromBytes($value)->toString();
        }

        throw new \InvalidArgumentException('Invalid binary UUID data.');
    }

    public function requiresSQLCommentHint(AbstractPlatform $platform): bool
    {
        return true;
    }
}
