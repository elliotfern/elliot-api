<?php

declare(strict_types=1);

namespace App\Application\Imatge\Storage;

use App\Domain\Imatge\Enum\ImatgeTipus;

interface ImatgeStorage
{
    public function store(
        string $sourcePath,
        string $fitxer,
        ImatgeTipus $tipus,
    ): string;

    public function replace(
        string $sourcePath,
        string $fitxer,
        ImatgeTipus $tipusOriginal,
        string $extensionOriginal,
        ImatgeTipus $tipusNou,
    ): string;

    public function commitReplacement(
        string $fitxer,
        ImatgeTipus $tipusOriginal,
        string $extensionOriginal,
    ): void;

    public function rollbackReplacement(
        string $fitxer,
        ImatgeTipus $tipusOriginal,
        string $extensionOriginal,
        ImatgeTipus $tipusNou,
        string $extensionNova,
    ): void;

    public function move(
        string $fitxer,
        ImatgeTipus $tipusOriginal,
        ImatgeTipus $tipusNou,
        string $extension,
    ): void;

    public function commitMove(
        string $fitxer,
        ImatgeTipus $tipusOriginal,
        string $extension,
    ): void;

    public function rollbackMove(
        string $fitxer,
        ImatgeTipus $tipusOriginal,
        ImatgeTipus $tipusNou,
        string $extension,
    ): void;

    public function prepareDelete(
        string $fitxer,
        ImatgeTipus $tipus,
        string $extension,
    ): bool;

    public function commitDelete(
        string $fitxer,
        ImatgeTipus $tipus,
        string $extension,
    ): void;

    public function rollbackDelete(
        string $fitxer,
        ImatgeTipus $tipus,
        string $extension,
    ): void;

    public function delete(
        string $fitxer,
        ImatgeTipus $tipus,
        string $extension,
    ): void;
}
