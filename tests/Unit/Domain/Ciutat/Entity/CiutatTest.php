<?php

declare(strict_types=1);

namespace Tests\Domain\Ciutat\Entity;

use App\Domain\Ciutat\Entity\Ciutat;
use App\Domain\Ciutat\ValueObject\CiutatId;
use App\Domain\Pais\ValueObject\PaisId;
use PHPUnit\Framework\TestCase;

final class CiutatTest extends TestCase
{
    private CiutatId $ciutatId;
    private PaisId $paisId;
    private \DateTimeImmutable $createdAt;
    private \DateTimeImmutable $updatedAt;
    private Ciutat $ciutat;

    protected function setUp(): void
    {
        $this->ciutatId = CiutatId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a1'
        );

        $this->paisId = PaisId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a2'
        );

        $this->createdAt = new \DateTimeImmutable('2026-01-01 10:00:00');
        $this->updatedAt = new \DateTimeImmutable('2026-01-01 10:00:00');

        $this->ciutat = new Ciutat(
            $this->ciutatId,
            'Barcelona',
            'Capital de Catalunya',
            $this->paisId,
            $this->createdAt,
            $this->updatedAt
        );
    }

    public function testGetters(): void
    {
        $this->assertSame($this->ciutatId, $this->ciutat->id());
        $this->assertSame('Barcelona', $this->ciutat->ciutat());
        $this->assertSame('Capital de Catalunya', $this->ciutat->descripcio());
        $this->assertSame($this->paisId, $this->ciutat->paisId());
        $this->assertSame($this->createdAt, $this->ciutat->createdAt());
        $this->assertSame($this->updatedAt, $this->ciutat->updatedAt());
    }

    public function testConstructorTrimsCityName(): void
    {
        $ciutat = new Ciutat(
            $this->ciutatId,
            '  Barcelona  ',
            'Capital de Catalunya',
            $this->paisId,
            $this->createdAt,
            $this->updatedAt
        );

        $this->assertSame('Barcelona', $ciutat->ciutat());
    }

    public function testConstructorTrimsDescription(): void
    {
        $ciutat = new Ciutat(
            $this->ciutatId,
            'Barcelona',
            '  Capital de Catalunya  ',
            $this->paisId,
            $this->createdAt,
            $this->updatedAt
        );

        $this->assertSame(
            'Capital de Catalunya',
            $ciutat->descripcio()
        );
    }

    public function testConstructorRejectsEmptyCityName(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Ciutat(
            $this->ciutatId,
            '   ',
            'Capital de Catalunya',
            $this->paisId,
            $this->createdAt,
            $this->updatedAt
        );
    }

    public function testConstructorRejectsEmptyDescription(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Ciutat(
            $this->ciutatId,
            'Barcelona',
            '   ',
            $this->paisId,
            $this->createdAt,
            $this->updatedAt
        );
    }

    public function testRenameUpdatesCityName(): void
    {
        $this->ciutat->rename('Girona');

        $this->assertSame('Girona', $this->ciutat->ciutat());
    }

    public function testRenameTrimsCityName(): void
    {
        $this->ciutat->rename('  Girona  ');

        $this->assertSame('Girona', $this->ciutat->ciutat());
    }

    public function testRenameUpdatesUpdatedAt(): void
    {
        $this->ciutat->rename('Girona');

        $this->assertNotSame(
            $this->updatedAt,
            $this->ciutat->updatedAt()
        );
    }

    public function testRenameRejectsEmptyCityName(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->ciutat->rename('   ');
    }

    public function testRenameDoesNotChangeNameWhenValidationFails(): void
    {
        try {
            $this->ciutat->rename('   ');
        } catch (\InvalidArgumentException) {
            // La operación debe rechazarse.
        }

        $this->assertSame('Barcelona', $this->ciutat->ciutat());
    }

    public function testUpdateDescription(): void
    {
        $this->ciutat->updateDescripcio('Ciutat de Girona');

        $this->assertSame(
            'Ciutat de Girona',
            $this->ciutat->descripcio()
        );
    }

    public function testUpdateDescriptionTrimsValue(): void
    {
        $this->ciutat->updateDescripcio('  Ciutat de Girona  ');

        $this->assertSame(
            'Ciutat de Girona',
            $this->ciutat->descripcio()
        );
    }

    public function testUpdateDescriptionRejectsEmptyValue(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->ciutat->updateDescripcio('   ');
    }

    public function testChangeCountry(): void
    {
        $nouPaisId = PaisId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a3'
        );

        $this->ciutat->changePais($nouPaisId);

        $this->assertSame($nouPaisId, $this->ciutat->paisId());
    }

    public function testChangeCountryUpdatesUpdatedAt(): void
    {
        $nouPaisId = PaisId::fromString(
            '019710e4-90e4-735f-896a-f9d11d7106a3'
        );

        $this->ciutat->changePais($nouPaisId);

        $this->assertNotSame(
            $this->updatedAt,
            $this->ciutat->updatedAt()
        );
    }
}
