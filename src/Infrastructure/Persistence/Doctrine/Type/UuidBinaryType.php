<?php

namespace Infrastructure\Persistence\Doctrine\Type;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;
use Ramsey\Uuid\Uuid;

final class UuidBinaryType extends Type
{
    public const NAME = 'uuid_binary';

    public function getSQLDeclaration(array $fieldDeclaration, AbstractPlatform $platform): string
    {
        return 'BINARY(16)';
    }

    public function convertToPHPValue($value, AbstractPlatform $platform): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        // Si es resource, lo convertimos a string binario
        if (is_resource($value)) {
            $value = stream_get_contents($value, -1, 0); // fuerza lectura completa
        }

        // Si aún así no es un string válido de 16 bytes → error
        if (!is_string($value) || strlen($value) !== 16) {
            throw new \InvalidArgumentException(
                "UuidBinaryType: se esperaba 16 bytes, recibido: " .
                    (is_string($value) ? strlen($value) . " bytes" : gettype($value))
            );
        }

        return Uuid::fromBytes($value)->toString();
    }

    public function convertToDatabaseValue($value, AbstractPlatform $platform): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        // PHP (string UUID) -> DB (bytes)
        return Uuid::fromString($value)->getBytes();
    }

    public function getName(): string
    {
        return self::NAME;
    }

    public function requiresSQLCommentHint(AbstractPlatform $platform): bool
    {
        return true;
    }
}
