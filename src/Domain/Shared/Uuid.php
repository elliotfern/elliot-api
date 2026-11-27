<?php

declare(strict_types=1);

namespace App\Domain\Shared;

final class Uuid
{
    public static function toBinary(string $uuid): string
    {
        if (!preg_match(
            '/\A[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}\z/',
            $uuid
        )) {
            throw new \InvalidArgumentException('Invalid UUID');
        }

        $binary = hex2bin(str_replace('-', '', $uuid));

        if (false === $binary) {
            throw new \InvalidArgumentException('Invalid UUID');
        }

        return $binary;
    }

    public static function toString(string $binary): string
    {
        if (16 !== strlen($binary)) {
            throw new \InvalidArgumentException('Invalid binary UUID');
        }

        $hex = bin2hex($binary);

        return sprintf(
            '%s-%s-%s-%s-%s',
            substr($hex, 0, 8),
            substr($hex, 8, 4),
            substr($hex, 12, 4),
            substr($hex, 16, 4),
            substr($hex, 20, 12)
        );
    }
}
