<?php

declare(strict_types=1);

namespace App\Domain\Persona\ValueObject;

final readonly class DataBiografica
{
    public function __construct(
        private ?int $dia,
        private ?int $mes,
        private ?int $any,
    ) {
        $this->validar();
    }

    public function dia(): ?int
    {
        return $this->dia;
    }

    public function mes(): ?int
    {
        return $this->mes;
    }

    public function any(): ?int
    {
        return $this->any;
    }

    public function esDesconeguda(): bool
    {
        return null === $this->dia
            && null === $this->mes
            && null === $this->any;
    }

    private function validar(): void
    {
        if (null !== $this->any && $this->any < 1) {
            throw new \InvalidArgumentException('El año debe ser un número positivo.');
        }

        if (null !== $this->mes && (
            $this->mes < 1 || $this->mes > 12
        )) {
            throw new \InvalidArgumentException('El mes debe estar comprendido entre 1 y 12.');
        }

        if (null !== $this->dia && (
            $this->dia < 1 || $this->dia > 31
        )) {
            throw new \InvalidArgumentException('El día debe estar comprendido entre 1 y 31.');
        }

        if (null !== $this->dia && (
            null === $this->mes || null === $this->any
        )) {
            throw new \InvalidArgumentException('Para indicar el día es necesario conocer el mes y el año.');
        }

        if (null !== $this->mes && null === $this->any) {
            throw new \InvalidArgumentException('Para indicar el mes es necesario conocer el año.');
        }

        if (
            null !== $this->dia
            && $this->dia > $this->diesDelMes($this->mes, $this->any)
        ) {
            throw new \InvalidArgumentException('El día no es válido para el mes y el año indicados.');
        }

    }

    private function diesDelMes(int $mes, int $any): int
    {
        return match ($mes) {
            2 => $this->esAnyDeTraspas($any) ? 29 : 28,
            4, 6, 9, 11 => 30,
            default => 31,
        };
    }

    private function esAnyDeTraspas(int $any): bool
    {
        return 0 === $any % 400
            || (
                0 === $any % 4
                && 0 !== $any % 100
            );
    }
}
