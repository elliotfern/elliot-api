<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Imatge\Entity;

use App\Domain\Imatge\Entity\Imatge;
use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Domain\Imatge\ValueObject\ImatgeId;
use PHPUnit\Framework\TestCase;

final class ImatgeTest extends TestCase
{
    private const UUID = '019b8f2a-1234-7000-8000-123456789abc';

    private const FITXER = 'fotografia-de-prova';

    private function crearImatge(
        ?\DateTimeImmutable $dataImatge = null,
        ?int $any = null,
    ): Imatge {
        return new Imatge(
            id: ImatgeId::fromString(self::UUID),
            fitxer: self::FITXER,
            imatge: 'Fotografia de prova',
            extension: 'jpg',
            tipus: ImatgeTipus::Persona,
            dataImatge: $dataImatge,
            any: $any,
            dateCreated: new \DateTimeImmutable('2026-01-01'),
        );
    }

    public function testCreaImatgeCorrectament(): void
    {
        $imatge = $this->crearImatge();

        self::assertSame(self::UUID, $imatge->id()->toString());
        self::assertSame(self::FITXER, $imatge->fitxer());
        self::assertSame('Fotografia de prova', $imatge->imatge());
        self::assertSame('jpg', $imatge->extension());
        self::assertSame(ImatgeTipus::Persona, $imatge->tipus());
        self::assertNull($imatge->dataImatge());
        self::assertNull($imatge->any());

        self::assertSame(
            '2026-01-01',
            $imatge->dateCreated()->format('Y-m-d'),
        );

        self::assertNull($imatge->dateModified());
    }

    public function testFitxerEsIndependentDeLIdentificadorUuid(): void
    {
        $imatge = $this->crearImatge();

        self::assertNotSame(
            $imatge->id()->toString(),
            $imatge->fitxer(),
        );
    }

    public function testNormalitzaElsCampsDeText(): void
    {
        $imatge = new Imatge(
            id: ImatgeId::fromString(self::UUID),
            fitxer: '  fotografia-de-prova  ',
            imatge: '  Fotografia de prova  ',
            extension: ' JPG ',
            tipus: ImatgeTipus::Persona,
            dataImatge: null,
            any: null,
            dateCreated: new \DateTimeImmutable('2026-01-01'),
        );

        self::assertSame('fotografia-de-prova', $imatge->fitxer());
        self::assertSame('Fotografia de prova', $imatge->imatge());
        self::assertSame('jpg', $imatge->extension());
    }

    public function testPermetUnFitxerAmbGuionsINumeros(): void
    {
        $imatge = new Imatge(
            id: ImatgeId::fromString(self::UUID),
            fitxer: 'crisi-economica-alemanya-1931',
            imatge: 'Crisi econòmica Alemanya 1931',
            extension: 'jpg',
            tipus: ImatgeTipus::Persona,
            dataImatge: null,
            any: null,
            dateCreated: new \DateTimeImmutable('2026-01-01'),
        );

        self::assertSame(
            'crisi-economica-alemanya-1931',
            $imatge->fitxer(),
        );
    }

    public function testNoPermetUnFitxerBuit(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Imatge(
            id: ImatgeId::fromString(self::UUID),
            fitxer: '   ',
            imatge: 'Fotografia de prova',
            extension: 'jpg',
            tipus: ImatgeTipus::Persona,
            dataImatge: null,
            any: null,
            dateCreated: new \DateTimeImmutable('2026-01-01'),
        );
    }

    public function testNoPermetUnFitxerAmbCaractersInvalids(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Imatge(
            id: ImatgeId::fromString(self::UUID),
            fitxer: '../fotografia',
            imatge: 'Fotografia de prova',
            extension: 'jpg',
            tipus: ImatgeTipus::Persona,
            dataImatge: null,
            any: null,
            dateCreated: new \DateTimeImmutable('2026-01-01'),
        );
    }

    public function testNoPermetUnFitxerAmbEspais(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Imatge(
            id: ImatgeId::fromString(self::UUID),
            fitxer: 'fotografia de prova',
            imatge: 'Fotografia de prova',
            extension: 'jpg',
            tipus: ImatgeTipus::Persona,
            dataImatge: null,
            any: null,
            dateCreated: new \DateTimeImmutable('2026-01-01'),
        );
    }

    public function testNoPermetUnNomDescriptiuBuit(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->crearImatge()->rename('   ');
    }

    public function testNoPermetUnaExtensioInvalida(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->crearImatge()->changeExtension('jpg/');
    }

    public function testNoPermetDataImatgeIAySimultaniament(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->crearImatge(
            dataImatge: new \DateTimeImmutable('2020-05-10 12:30:00'),
            any: 2020,
        );
    }

    public function testNoPermetUnAnyInvalid(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->crearImatge(any: 0);
    }

    public function testRenameActualitzaElNomIDateModified(): void
    {
        $imatge = $this->crearImatge();

        $imatge->rename('Nou nom descriptiu');

        self::assertSame('Nou nom descriptiu', $imatge->imatge());
        self::assertSame(self::FITXER, $imatge->fitxer());
        self::assertInstanceOf(
            \DateTimeImmutable::class,
            $imatge->dateModified(),
        );
    }

    public function testRenameAmbElMateixNomNoModificaLaImatge(): void
    {
        $imatge = $this->crearImatge();

        $imatge->rename('Fotografia de prova');

        self::assertNull($imatge->dateModified());
    }

    public function testChangeTipusActualitzaElTipus(): void
    {
        $imatge = $this->crearImatge();

        $imatge->changeTipus(ImatgeTipus::Blog);

        self::assertSame(ImatgeTipus::Blog, $imatge->tipus());
        self::assertSame(self::FITXER, $imatge->fitxer());
        self::assertInstanceOf(
            \DateTimeImmutable::class,
            $imatge->dateModified(),
        );
    }

    public function testChangeDataImatgeActualitzaLaData(): void
    {
        $imatge = $this->crearImatge();

        $dataImatge = new \DateTimeImmutable('2020-05-10 12:30:00');

        $imatge->changeDataImatge($dataImatge, null);

        self::assertSame($dataImatge, $imatge->dataImatge());
        self::assertNull($imatge->any());
        self::assertInstanceOf(
            \DateTimeImmutable::class,
            $imatge->dateModified(),
        );
    }

    public function testChangeDataImatgePermetIndicarNomesLAny(): void
    {
        $imatge = $this->crearImatge();

        $imatge->changeDataImatge(null, 1940);

        self::assertNull($imatge->dataImatge());
        self::assertSame(1940, $imatge->any());
    }

    public function testChangeDataImatgeNoPermetDataIAnySimultaniament(): void
    {
        $imatge = $this->crearImatge();

        $this->expectException(\InvalidArgumentException::class);

        $imatge->changeDataImatge(
            new \DateTimeImmutable('2020-05-10'),
            2020,
        );
    }

    public function testChangeExtensionActualitzaLextensio(): void
    {
        $imatge = $this->crearImatge();

        $imatge->changeExtension('PNG');

        self::assertSame('png', $imatge->extension());
        self::assertSame(self::FITXER, $imatge->fitxer());

        self::assertInstanceOf(
            \DateTimeImmutable::class,
            $imatge->dateModified(),
        );
    }

    public function testChangeExtensionAmbLaMateixaExtensioNoModificaLaImatge(): void
    {
        $imatge = $this->crearImatge();

        $imatge->changeExtension(' JPG ');

        self::assertSame('jpg', $imatge->extension());
        self::assertNull($imatge->dateModified());
    }
}
