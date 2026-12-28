<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Persona\ValueObject;

use App\Domain\Persona\ValueObject\DataBiografica;
use PHPUnit\Framework\TestCase;

final class DataBiograficaTest extends TestCase
{
    public function testCanBeCreatedWithUnknownDate(): void
    {
        $data = new DataBiografica(null, null, null);

        self::assertNull($data->dia());
        self::assertNull($data->mes());
        self::assertNull($data->any());
        self::assertTrue($data->esDesconeguda());
    }

    public function testCanBeCreatedWithOnlyYear(): void
    {
        $data = new DataBiografica(null, null, 1936);

        self::assertNull($data->dia());
        self::assertNull($data->mes());
        self::assertSame(1936, $data->any());
        self::assertFalse($data->esDesconeguda());
    }

    public function testCanBeCreatedWithMonthAndYear(): void
    {
        $data = new DataBiografica(null, 7, 1936);

        self::assertNull($data->dia());
        self::assertSame(7, $data->mes());
        self::assertSame(1936, $data->any());
    }

    public function testCanBeCreatedWithCompleteDate(): void
    {
        $data = new DataBiografica(18, 7, 1936);

        self::assertSame(18, $data->dia());
        self::assertSame(7, $data->mes());
        self::assertSame(1936, $data->any());
    }

    public function testAcceptsLeapDayInLeapYear(): void
    {
        $data = new DataBiografica(29, 2, 2024);

        self::assertSame(29, $data->dia());
    }

    public function testRejectsLeapDayInNonLeapYear(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new DataBiografica(29, 2, 2023);
    }

    public function testRejectsDayWithoutMonth(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new DataBiografica(18, null, 1936);
    }

    public function testRejectsDayWithoutYear(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new DataBiografica(18, 7, null);
    }

    public function testRejectsMonthWithoutYear(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new DataBiografica(null, 7, null);
    }

    public function testRejectsInvalidMonth(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new DataBiografica(null, 13, 1936);
    }

    public function testRejectsInvalidDay(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new DataBiografica(32, 7, 1936);
    }

    public function testRejectsDayThatDoesNotExistInMonth(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new DataBiografica(31, 4, 1936);
    }

    public function testAcceptsYearBeforeChrist(): void
    {
        $data = new DataBiografica(null, null, -428);

        self::assertSame(-428, $data->any());
    }

    public function testAcceptsCompleteDateBeforeChrist(): void
    {
        $data = new DataBiografica(15, 3, -428);

        self::assertSame(15, $data->dia());
        self::assertSame(3, $data->mes());
        self::assertSame(-428, $data->any());
    }

    public function testRejectsYearZero(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new DataBiografica(null, null, 0);
    }
}
