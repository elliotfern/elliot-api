<?php

declare(strict_types=1);

namespace App\Application\Imatge\Storage;

use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\ValueObject\ImatgeId;

interface ImatgeStorage
{
    public function store(
        string $sourcePath,
        ImatgeId $id,
        ImatgeTipus $tipus,
    ): string;

    public function replace(
        string $sourcePath,
        ImatgeId $id,
        ImatgeTipus $tipusOriginal,
        string $extensionOriginal,
        ImatgeTipus $tipusNou,
    ): string;

    public function commitReplacement(
        ImatgeId $id,
        ImatgeTipus $tipusOriginal,
        string $extensionOriginal,
    ): void;

    public function rollbackReplacement(
        ImatgeId $id,
        ImatgeTipus $tipusOriginal,
        string $extensionOriginal,
        ImatgeTipus $tipusNou,
        string $extensionNova,
    ): void;

    public function move(
        ImatgeId $id,
        ImatgeTipus $tipusOriginal,
        ImatgeTipus $tipusNou,
        string $extension,
    ): void;

    public function commitMove(
        ImatgeId $id,
        ImatgeTipus $tipusOriginal,
        string $extension,
    ): void;

    public function rollbackMove(
        ImatgeId $id,
        ImatgeTipus $tipusOriginal,
        ImatgeTipus $tipusNou,
        string $extension,
    ): void;

    public function prepareDelete(
        ImatgeId $id,
        ImatgeTipus $tipus,
        string $extension,
    ): bool;

    public function commitDelete(
        ImatgeId $id,
        ImatgeTipus $tipus,
        string $extension,
    ): void;

    public function rollbackDelete(
        ImatgeId $id,
        ImatgeTipus $tipus,
        string $extension,
    ): void;

    public function delete(
        ImatgeId $id,
        ImatgeTipus $tipus,
        string $extension,
    ): void;
}
