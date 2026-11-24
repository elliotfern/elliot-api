<?php

declare(strict_types=1);

namespace Tests\Domain\Pais\Entity;

use App\Domain\Pais\Entity\Pais;
use App\Domain\Pais\ValueObject\PaisId;
use PHPUnit\Framework\TestCase;

class PaisTest extends TestCase
{
    private PaisId $paisId;
    private \DateTimeImmutable $createdAt;
    private \DateTimeImmutable $updatedAt;
    private Pais $pais;

    protected function setUp(): void
    {
        $this->paisId = PaisId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a1'
        );

        $this->createdAt = new \DateTimeImmutable('2026-01-01 10:00:00');
        $this->updatedAt = new \DateTimeImmutable('2026-01-01 10:00:00');

        $this->pais = new Pais(
            $this->paisId,
            'España',
            $this->createdAt,
            $this->updatedAt
        );
    }

    public function testGetters(): void
    {
        $this->assertSame($this->paisId, $this->pais->id());
        $this->assertSame('España', $this->pais->pais());
        $this->assertSame($this->createdAt, $this->pais->createdAt());
        $this->assertSame($this->updatedAt, $this->pais->updatedAt());
    }

    public function testConstructorTrimsCountryName(): void
    {
        $pais = new Pais(
            $this->paisId,
            '  Francia  ',
            $this->createdAt,
            $this->updatedAt
        );

        $this->assertSame('Francia', $pais->pais());
    }

    public function testConstructorRejectsEmptyCountryName(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'El nombre del país no puede estar vacío.'
        );

        new Pais(
            $this->paisId,
            '   ',
            $this->createdAt,
            $this->updatedAt
        );
    }

    public function testRenameUpdatesCountryName(): void
    {
        $this->pais->rename('Portugal');

        $this->assertSame('Portugal', $this->pais->pais());
    }

    public function testRenameTrimsCountryName(): void
    {
        $this->pais->rename('  Italia  ');

        $this->assertSame('Italia', $this->pais->pais());
    }

    public function testRenameUpdatesUpdatedAt(): void
    {
        $this->pais->rename('Alemania');

        $this->assertNotSame(
            $this->updatedAt,
            $this->pais->updatedAt()
        );

        $this->assertInstanceOf(
            \DateTimeImmutable::class,
            $this->pais->updatedAt()
        );
    }

    public function testRenameRejectsEmptyCountryName(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'El nombre del país no puede estar vacío.'
        );

        $this->pais->rename('   ');
    }

    public function testRenameDoesNotChangeNameWhenValidationFails(): void
    {
        try {
            $this->pais->rename('   ');
        } catch (\InvalidArgumentException) {
            // La operación debe rechazarse.
        }

        $this->assertSame('España', $this->pais->pais());
    }
}
