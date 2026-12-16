<?php

declare(strict_types=1);

namespace App\Domain\Imatge\Entity;

use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\ValueObject\ImatgeId;

final class Imatge
{
    private string $fitxer;
    private string $imatge;
    private string $extension;
    private ImatgeTipus $tipus;
    private ?\DateTimeImmutable $dataImatge;
    private ?int $any;

    public function __construct(
        private readonly ImatgeId $id,
        string $fitxer,
        string $imatge,
        string $extension,
        ImatgeTipus $tipus,
        ?\DateTimeImmutable $dataImatge,
        ?int $any,
        private readonly \DateTimeImmutable $dateCreated,
        private ?\DateTimeImmutable $dateModified = null,
    ) {
        $this->fitxer = $this->normalitzarFitxer($fitxer);
        $this->imatge = $this->normalitzarImatge($imatge);
        $this->extension = $this->normalitzarExtension($extension);
        $this->tipus = $tipus;

        $this->validarDataImatge($dataImatge, $any);

        $this->dataImatge = $dataImatge;
        $this->any = $any;
    }

    public function id(): ImatgeId
    {
        return $this->id;
    }

    /**
     * Nom físic del fitxer, independent de l'identificador UUID.
     */
    public function fitxer(): string
    {
        return $this->fitxer;
    }

    public function imatge(): string
    {
        return $this->imatge;
    }

    public function extension(): string
    {
        return $this->extension;
    }

    public function tipus(): ImatgeTipus
    {
        return $this->tipus;
    }

    public function dataImatge(): ?\DateTimeImmutable
    {
        return $this->dataImatge;
    }

    public function any(): ?int
    {
        return $this->any;
    }

    public function dateCreated(): \DateTimeImmutable
    {
        return $this->dateCreated;
    }

    public function dateModified(): ?\DateTimeImmutable
    {
        return $this->dateModified;
    }

    public function rename(string $imatge): void
    {
        $imatge = $this->normalitzarImatge($imatge);

        if ($this->imatge === $imatge) {
            return;
        }

        $this->imatge = $imatge;
        $this->markAsModified();
    }

    public function changeTipus(ImatgeTipus $tipus): void
    {
        if ($this->tipus === $tipus) {
            return;
        }

        $this->tipus = $tipus;
        $this->markAsModified();
    }

    public function changeDataImatge(
        ?\DateTimeImmutable $dataImatge,
        ?int $any,
    ): void {
        $this->validarDataImatge($dataImatge, $any);

        if ($this->dataImatge == $dataImatge && $this->any === $any) {
            return;
        }

        $this->dataImatge = $dataImatge;
        $this->any = $any;
        $this->markAsModified();
    }

    public function changeExtension(string $extension): void
    {
        $extension = $this->normalitzarExtension($extension);

        if ($this->extension === $extension) {
            return;
        }

        $this->extension = $extension;
        $this->markAsModified();
    }

    private function normalitzarFitxer(string $fitxer): string
    {
        $fitxer = trim($fitxer);

        if (
            '' === $fitxer
            || !preg_match('/\A[a-zA-Z0-9]+(?:[-_][a-zA-Z0-9]+)*\z/', $fitxer)
        ) {
            throw new \InvalidArgumentException('El nom físic del fitxer no és vàlid.');
        }

        return $fitxer;
    }

    private function normalitzarImatge(string $imatge): string
    {
        $imatge = trim($imatge);

        if ('' === $imatge) {
            throw new \InvalidArgumentException('El nom descriptiu de la imatge no pot estar buit.');
        }

        return $imatge;
    }

    private function normalitzarExtension(string $extension): string
    {
        $extension = strtolower(trim($extension));

        if (
            '' === $extension
            || !preg_match('/\A[a-z0-9]{1,10}\z/', $extension)
        ) {
            throw new \InvalidArgumentException('L’extensió del fitxer no és vàlida.');
        }

        return $extension;
    }

    private function validarDataImatge(
        ?\DateTimeImmutable $dataImatge,
        ?int $any,
    ): void {
        if (null !== $dataImatge && null !== $any) {
            throw new \InvalidArgumentException('No es poden indicar simultàniament la data i l’any de la imatge.');
        }

        if (null !== $any && ($any < 1 || $any > 9999)) {
            throw new \InvalidArgumentException('L’any de la imatge no és vàlid.');
        }
    }

    private function markAsModified(): void
    {
        $this->dateModified = new \DateTimeImmutable();
    }
}
