<?php

declare(strict_types=1);

namespace Tests\Integration\Infrastructure\Imatge\Storage;

use App\Domain\Imatge\Enum\ImatgeTipus;
use App\Infrastructure\Imatge\Storage\LocalImatgeStorage;
use PHPUnit\Framework\TestCase;

final class LocalImatgeStorageTest extends TestCase
{
    private string $rootPath;

    private LocalImatgeStorage $storage;

    protected function setUp(): void
    {
        $this->rootPath = sys_get_temp_dir()
            .DIRECTORY_SEPARATOR
            .'elliot-api-imatges-'
            .bin2hex(random_bytes(8));

        $this->storage = new LocalImatgeStorage($this->rootPath);
    }

    protected function tearDown(): void
    {
        $this->eliminarDirectori($this->rootPath);
    }

    public function testConstructorRebutjaUnDirectoriArrelBuit(): void
    {
        $this->expectException(\RuntimeException::class);

        new LocalImatgeStorage('   ');
    }

    public function testStoreDesaUnaImatgeJpeg(): void
    {
        $sourcePath = $this->crearImatgeJpeg();
        $fitxer = 'imatge-test';

        $extension = $this->storage->store(
            $sourcePath,
            $fitxer,
            ImatgeTipus::Persona,
        );

        $destination = $this->pathImatge(
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
        );

        self::assertSame('jpg', $extension);
        self::assertFileExists($destination);
        self::assertSame(
            file_get_contents($sourcePath),
            file_get_contents($destination),
        );
    }

    public function testStoreUtilitzaElMimeRealINoLextensioOriginal(): void
    {
        $sourcePath = $this->crearImatgeJpeg('imatge.png');
        $fitxer = 'imatge-test';

        $extension = $this->storage->store(
            $sourcePath,
            $fitxer,
            ImatgeTipus::Persona,
        );

        self::assertSame('jpg', $extension);
        self::assertFileExists(
            $this->pathImatge($fitxer, ImatgeTipus::Persona, 'jpg'),
        );
        self::assertFileDoesNotExist(
            $this->pathImatge($fitxer, ImatgeTipus::Persona, 'png'),
        );
    }

    public function testStoreCreaElDirectoriSiNoExisteix(): void
    {
        $sourcePath = $this->crearImatgeJpeg();
        $fitxer = 'imatge-test';

        $this->storage->store(
            $sourcePath,
            $fitxer,
            ImatgeTipus::HistoriaImatge,
        );

        self::assertDirectoryExists(
            $this->rootPath.DIRECTORY_SEPARATOR.'historia-imatge',
        );
    }

    public function testStoreUtilitzaElDirectoriWebIcones(): void
    {
        $sourcePath = $this->crearImatgeJpeg();
        $fitxer = 'imatge-test';

        $this->storage->store(
            $sourcePath,
            $fitxer,
            ImatgeTipus::Icones,
        );

        self::assertFileExists(
            $this->rootPath
            .DIRECTORY_SEPARATOR
            .'web-icones'
            .DIRECTORY_SEPARATOR
            .$fitxer
            .'.jpg',
        );
    }

    public function testStoreRebutjaUnNomDeFitxerInsegur(): void
    {
        $sourcePath = $this->crearImatgeJpeg();

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'El nom del fitxer de la imatge no és vàlid.',
        );

        $this->storage->store(
            $sourcePath,
            '../imatge',
            ImatgeTipus::HistoriaImatge,
        );
    }

    public function testStoreRebutjaUnFitxerInexistent(): void
    {
        $this->expectException(\RuntimeException::class);

        $this->storage->store(
            $this->rootPath.DIRECTORY_SEPARATOR.'inexistent.jpg',
            'imatge-inexistent',
            ImatgeTipus::Persona,
        );
    }

    public function testStoreRebutjaUnFormatNoPermes(): void
    {
        $sourcePath = $this->crearFitxerText();

        $this->expectException(\RuntimeException::class);

        $this->storage->store(
            $sourcePath,
            'imatge-inexistent',
            ImatgeTipus::Persona,
        );
    }

    public function testStoreRebutjaUnaImatgeSuperiorAlsDosMb(): void
    {
        $sourcePath = $this->crearImatgeJpeg();

        $handle = fopen($sourcePath, 'ab');

        self::assertIsResource($handle);

        fwrite($handle, str_repeat('x', 2 * 1024 * 1024));
        fclose($handle);

        $this->expectException(\RuntimeException::class);

        $this->storage->store(
            $sourcePath,
            'imatge-inexistent',
            ImatgeTipus::Persona,
        );
    }

    public function testStoreRebutjaUnIdentificadorJaExistent(): void
    {
        $sourcePath = $this->crearImatgeJpeg();
        $fitxer = 'imatge-test';

        $this->storage->store(
            $sourcePath,
            $fitxer,
            ImatgeTipus::Persona,
        );

        $this->expectException(\RuntimeException::class);

        $this->storage->store(
            $sourcePath,
            $fitxer,
            ImatgeTipus::Persona,
        );
    }

    public function testDeleteEliminaUnaImatge(): void
    {
        $sourcePath = $this->crearImatgeJpeg();
        $fitxer = 'imatge-test';

        $this->storage->store(
            $sourcePath,
            $fitxer,
            ImatgeTipus::Persona,
        );

        $destination = $this->pathImatge(
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
        );

        self::assertFileExists($destination);

        $this->storage->delete(
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
        );

        self::assertFileDoesNotExist($destination);
    }

    public function testDeleteAcceptaUnaExtensioAmbPuntIMajuscules(): void
    {
        $sourcePath = $this->crearImatgeJpeg();
        $fitxer = 'imatge-test';

        $this->storage->store(
            $sourcePath,
            $fitxer,
            ImatgeTipus::Persona,
        );

        $this->storage->delete(
            $fitxer,
            ImatgeTipus::Persona,
            '.JPG',
        );

        self::assertFileDoesNotExist(
            $this->pathImatge($fitxer, ImatgeTipus::Persona, 'jpg'),
        );
    }

    public function testDeleteNoFallaSiLaImatgeNoExisteix(): void
    {
        $this->storage->delete(
            'imatge-inexistent',
            ImatgeTipus::Persona,
            'jpg',
        );

        self::assertTrue(true);
    }

    public function testDeleteRebutjaUnaExtensioNoPermesa(): void
    {
        $this->expectException(\RuntimeException::class);

        $this->storage->delete(
            'imatge-inexistent',
            ImatgeTipus::Persona,
            'svg',
        );
    }

    public function testReplaceSubstitueixElFitxerIConservaElRespatller(): void
    {
        $originalPath = $this->crearImatgeJpeg('original.jpg');
        $novaPath = $this->crearImatgeJpeg('nova.jpg');

        file_put_contents($novaPath, 'nova');

        // Recuperem un JPEG identificable després d'afegir contingut.
        $novaPath = $this->crearImatgeJpeg('nova-real.jpg');
        file_put_contents($novaPath, file_get_contents($originalPath).'nova');

        $fitxer = 'imatge-test';

        $this->storage->store(
            $originalPath,
            $fitxer,
            ImatgeTipus::Persona,
        );

        $original = $this->pathImatge(
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
        );

        $extension = $this->storage->replace(
            $novaPath,
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
            ImatgeTipus::Persona,
        );

        self::assertSame('jpg', $extension);
        self::assertFileExists($original);
        self::assertFileExists($original.'.backup');
        self::assertSame(
            file_get_contents($novaPath),
            file_get_contents($original),
        );
        self::assertNotSame(
            file_get_contents($original.'.backup'),
            file_get_contents($original),
        );
    }

    public function testReplaceCanviaElTipusIDirectori(): void
    {
        $originalPath = $this->crearImatgeJpeg('original.jpg');
        $novaPath = $this->crearImatgeJpeg('nova.jpg');

        $fitxer = 'imatge-test';

        $this->storage->store(
            $originalPath,
            $fitxer,
            ImatgeTipus::Persona,
        );

        $extension = $this->storage->replace(
            $novaPath,
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
            ImatgeTipus::Blog,
        );

        self::assertSame('jpg', $extension);

        self::assertFileExists(
            $this->pathImatge($fitxer, ImatgeTipus::Blog, 'jpg'),
        );

        self::assertFileDoesNotExist(
            $this->pathImatge($fitxer, ImatgeTipus::Persona, 'jpg'),
        );

        self::assertFileExists(
            $this->pathImatge($fitxer, ImatgeTipus::Persona, 'jpg').'.backup',
        );
    }

    public function testReplaceCanviaLExtensio(): void
    {
        $originalPath = $this->crearImatgeJpeg('original.jpg');
        $novaPath = $this->crearImatgePng();

        $fitxer = 'imatge-test';

        $this->storage->store(
            $originalPath,
            $fitxer,
            ImatgeTipus::Persona,
        );

        $extension = $this->storage->replace(
            $novaPath,
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
            ImatgeTipus::Persona,
        );

        self::assertSame('png', $extension);

        self::assertFileExists(
            $this->pathImatge($fitxer, ImatgeTipus::Persona, 'png'),
        );

        self::assertFileDoesNotExist(
            $this->pathImatge($fitxer, ImatgeTipus::Persona, 'jpg'),
        );

        self::assertFileExists(
            $this->pathImatge($fitxer, ImatgeTipus::Persona, 'jpg').'.backup',
        );
    }

    public function testReplaceRebutjaUnaImatgeNovaInvalidaSenseModificarLOriginal(): void
    {
        $originalPath = $this->crearImatgeJpeg();
        $novaPath = $this->crearFitxerText();
        $fitxer = 'imatge-test';

        $this->storage->store(
            $originalPath,
            $fitxer,
            ImatgeTipus::Persona,
        );

        $original = $this->pathImatge(
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
        );

        $contingutOriginal = file_get_contents($original);

        try {
            $this->storage->replace(
                $novaPath,
                $fitxer,
                ImatgeTipus::Persona,
                'jpg',
                ImatgeTipus::Blog,
            );

            self::fail('S\'esperava una excepció per format no permès.');
        } catch (\RuntimeException) {
            self::assertFileExists($original);
            self::assertSame(
                $contingutOriginal,
                file_get_contents($original),
            );
            self::assertFileDoesNotExist($original.'.backup');
        }
    }

    public function testCommitReplacementEliminaElRespatller(): void
    {
        $originalPath = $this->crearImatgeJpeg('original.jpg');
        $novaPath = $this->crearImatgeJpeg('nova.jpg');
        $fitxer = 'imatge-test';

        $this->storage->store(
            $originalPath,
            $fitxer,
            ImatgeTipus::Persona,
        );

        $this->storage->replace(
            $novaPath,
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
            ImatgeTipus::Blog,
        );

        $backup = $this->pathImatge(
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
        ).'.backup';

        self::assertFileExists($backup);

        $this->storage->commitReplacement(
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
        );

        self::assertFileDoesNotExist($backup);
        self::assertFileExists(
            $this->pathImatge($fitxer, ImatgeTipus::Blog, 'jpg'),
        );
    }

    public function testRollbackReplacementRecuperaElFitxerOriginal(): void
    {
        $originalPath = $this->crearImatgeJpeg('original.jpg');
        $novaPath = $this->crearImatgeJpeg('nova.jpg');

        file_put_contents($novaPath, file_get_contents($originalPath).'nova');

        $fitxer = 'imatge-test';

        $this->storage->store(
            $originalPath,
            $fitxer,
            ImatgeTipus::Persona,
        );

        $original = $this->pathImatge(
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
        );

        $contingutOriginal = file_get_contents($original);

        $this->storage->replace(
            $novaPath,
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
            ImatgeTipus::Blog,
        );

        $this->storage->rollbackReplacement(
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
            ImatgeTipus::Blog,
            'jpg',
        );

        self::assertFileExists($original);
        self::assertSame(
            $contingutOriginal,
            file_get_contents($original),
        );

        self::assertFileDoesNotExist(
            $this->pathImatge($fitxer, ImatgeTipus::Blog, 'jpg'),
        );

        self::assertFileDoesNotExist($original.'.backup');
    }

    private function crearImatgeJpeg(
        string $nom = 'imatge.jpg',
    ): string {
        $directory = $this->rootPath
            .DIRECTORY_SEPARATOR
            .'origen';

        if (!is_dir($directory)) {
            mkdir($directory, 0750, true);
        }

        $path = $directory.DIRECTORY_SEPARATOR.$nom;

        // Capçalera JPEG mínima identificable per finfo.
        $jpeg = "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01\x01"
            ."\x00\x00\x01\x00\x01\x00\x00\xFF\xD9";

        file_put_contents($path, $jpeg);

        return $path;
    }

    private function crearImatgePng(): string
    {
        $directory = $this->rootPath
            .DIRECTORY_SEPARATOR
            .'origen';

        if (!is_dir($directory)) {
            mkdir($directory, 0750, true);
        }

        $path = $directory.DIRECTORY_SEPARATOR.'imatge.png';

        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/pV8AAAAASUVORK5CYII=',
            true,
        );

        self::assertIsString($png);
        file_put_contents($path, $png);

        return $path;
    }

    private function crearFitxerText(): string
    {
        $directory = $this->rootPath
            .DIRECTORY_SEPARATOR
            .'origen';

        if (!is_dir($directory)) {
            mkdir($directory, 0750, true);
        }

        $path = $directory.DIRECTORY_SEPARATOR.'document.txt';

        file_put_contents($path, 'Això no és una imatge.');

        return $path;
    }

    private function pathImatge(
        string $fitxer,
        ImatgeTipus $tipus,
        string $extension,
    ): string {
        $directori = match ($tipus) {
            ImatgeTipus::Icones => 'web-icones',
            default => $tipus->value,
        };

        return $this->rootPath
            .DIRECTORY_SEPARATOR
            .$directori
            .DIRECTORY_SEPARATOR
            .$fitxer
            .'.'
            .$extension;
    }

    private function eliminarDirectori(string $directory): void
    {
        if (!is_dir($directory)) {
            return;
        }

        $items = scandir($directory);

        if (false === $items) {
            return;
        }

        foreach ($items as $item) {
            if ('.' === $item || '..' === $item) {
                continue;
            }

            $path = $directory.DIRECTORY_SEPARATOR.$item;

            if (is_dir($path)) {
                $this->eliminarDirectori($path);
                continue;
            }

            unlink($path);
        }

        rmdir($directory);
    }

    public function testMoveTraslladaLaImatgeIConservaElRespatller(): void
    {
        $sourcePath = $this->crearImatgeJpeg();
        $fitxer = 'imatge-test';

        $this->storage->store($sourcePath, $fitxer, ImatgeTipus::Persona);

        $original = $this->pathImatge($fitxer, ImatgeTipus::Persona, 'jpg');
        $nou = $this->pathImatge($fitxer, ImatgeTipus::Blog, 'jpg');

        $this->storage->move(
            $fitxer,
            ImatgeTipus::Persona,
            ImatgeTipus::Blog,
            'jpg',
        );

        self::assertFileDoesNotExist($original);
        self::assertFileExists($original.'.backup');
        self::assertFileExists($nou);
    }

    public function testCommitMoveEliminaElRespatller(): void
    {
        $sourcePath = $this->crearImatgeJpeg();
        $fitxer = 'imatge-test';

        $this->storage->store($sourcePath, $fitxer, ImatgeTipus::Persona);
        $this->storage->move($fitxer, ImatgeTipus::Persona, ImatgeTipus::Blog, 'jpg');
        $backup = $this->pathImatge($fitxer, ImatgeTipus::Persona, 'jpg').'.backup';

        self::assertFileExists($backup);

        $this->storage->commitMove($fitxer, ImatgeTipus::Persona, 'jpg');

        self::assertFileDoesNotExist($backup);
        self::assertFileExists($this->pathImatge($fitxer, ImatgeTipus::Blog, 'jpg'));
    }

    public function testRollbackMoveRecuperaElFitxerOriginal(): void
    {
        $sourcePath = $this->crearImatgeJpeg();
        $fitxer = 'imatge-test';

        $this->storage->store($sourcePath, $fitxer, ImatgeTipus::Persona);
        $original = $this->pathImatge($fitxer, ImatgeTipus::Persona, 'jpg');
        $contingutOriginal = file_get_contents($original);

        $this->storage->move($fitxer, ImatgeTipus::Persona, ImatgeTipus::Blog, 'jpg');
        $this->storage->rollbackMove($fitxer, ImatgeTipus::Persona, ImatgeTipus::Blog, 'jpg');

        self::assertFileExists($original);
        self::assertSame($contingutOriginal, file_get_contents($original));
        self::assertFileDoesNotExist($this->pathImatge($fitxer, ImatgeTipus::Blog, 'jpg'));
        self::assertFileDoesNotExist($original.'.backup');
    }

    public function testPrepareDeleteApartaElFitxerOriginal(): void
    {
        $sourcePath = $this->crearImatgeJpeg();
        $fitxer = 'imatge-test';

        $this->storage->store(
            $sourcePath,
            $fitxer,
            ImatgeTipus::Persona,
        );

        $original = $this->pathImatge(
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
        );

        $backup = $original.'.delete-backup';

        self::assertFileExists($original);

        $prepared = $this->storage->prepareDelete(
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
        );

        self::assertTrue($prepared);
        self::assertFileDoesNotExist($original);
        self::assertFileExists($backup);
    }

    public function testPrepareDeleteRetornaFalseSiElFitxerNoExisteix(): void
    {
        $prepared = $this->storage->prepareDelete(
            'imatge-inexistent',
            ImatgeTipus::Persona,
            'jpg',
        );

        self::assertFalse($prepared);
    }

    public function testCommitDeleteEliminaDefinitivamentElFitxer(): void
    {
        $sourcePath = $this->crearImatgeJpeg();
        $fitxer = 'imatge-test';

        $this->storage->store(
            $sourcePath,
            $fitxer,
            ImatgeTipus::Persona,
        );

        $original = $this->pathImatge(
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
        );

        $this->storage->prepareDelete(
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
        );

        $this->storage->commitDelete(
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
        );

        self::assertFileDoesNotExist($original);
        self::assertFileDoesNotExist($original.'.delete-backup');
    }

    public function testRollbackDeleteRecuperaElFitxerOriginal(): void
    {
        $sourcePath = $this->crearImatgeJpeg();
        $fitxer = 'imatge-test';

        $this->storage->store(
            $sourcePath,
            $fitxer,
            ImatgeTipus::Persona,
        );

        $original = $this->pathImatge(
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
        );

        $contingutOriginal = file_get_contents($original);

        $this->storage->prepareDelete(
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
        );

        $this->storage->rollbackDelete(
            $fitxer,
            ImatgeTipus::Persona,
            'jpg',
        );

        self::assertFileExists($original);
        self::assertSame(
            $contingutOriginal,
            file_get_contents($original),
        );
        self::assertFileDoesNotExist($original.'.delete-backup');
    }
}
