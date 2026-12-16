<?php

declare(strict_types=1);

namespace App\Infrastructure\Imatge\Storage;

use App\Application\Imatge\Storage\ImatgeStorage;
use App\Domain\Imatge\Enum\ImatgeTipus;

final readonly class LocalImatgeStorage implements ImatgeStorage
{
    private const array ALLOWED_MIME_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
    ];

    private const int MAX_FILE_SIZE = 2 * 1024 * 1024;

    private const int FILE_PERMISSIONS = 0644;

    private const array DIRECTORIS = [
        ImatgeTipus::Persona->value => 'persona',
        ImatgeTipus::BibliotecaLlibre->value => 'biblioteca-llibre',
        ImatgeTipus::HistoriaImatge->value => 'historia-imatge',
        ImatgeTipus::HistoriaEsdeveniment->value => 'historia-esdeveniment',
        ImatgeTipus::HistoriaCurs->value => 'historia-curs',
        ImatgeTipus::HistoriaOrganitzacio->value => 'historia-organitzacio',
        ImatgeTipus::CinemaSerie->value => 'cinema-serie',
        ImatgeTipus::CinemaPelicula->value => 'cinema-pelicula',
        ImatgeTipus::Viatge->value => 'viatge',
        ImatgeTipus::HistoriaMapa->value => 'historia-mapa',
        ImatgeTipus::Blog->value => 'blog',
        ImatgeTipus::HistoriaInfografia->value => 'historia-infografia',
        ImatgeTipus::HistoriaCronologia->value => 'historia-cronologia',
        ImatgeTipus::ViatgeEspai->value => 'viatge-espai',
        ImatgeTipus::UsuarisAvatar->value => 'usuaris-avatar',
        ImatgeTipus::Icones->value => 'web-icones',
        ImatgeTipus::LogosEmpreses->value => 'logos-empreses',
        ImatgeTipus::GaleriaImatges->value => 'galeria-imatges',
    ];

    private string $rootPath;

    public function __construct(string $rootPath)
    {
        $rootPath = trim($rootPath);
        $rootPath = rtrim($rootPath, DIRECTORY_SEPARATOR);

        if ('' === $rootPath) {
            throw new \RuntimeException('El directori arrel de les imatges no està configurat.');
        }

        $this->rootPath = $rootPath;
    }

    public function store(string $sourcePath, string $fitxer, ImatgeTipus $tipus): string
    {
        $extension = $this->validateSource($sourcePath);
        $directory = $this->directoryFor($tipus);
        $this->ensureDirectoryExists($directory);
        $destination = $this->filePath($fitxer, $tipus, $extension);

        if (file_exists($destination)) {
            throw new \RuntimeException('Ja existeix un fitxer amb aquest identificador.');
        }

        $temporaryFile = $this->createTemporaryFile($directory);

        try {
            if (!copy($sourcePath, $temporaryFile)) {
                throw new \RuntimeException('No s\'ha pogut copiar la imatge al servidor.');
            }

            $this->setFilePermissions($temporaryFile);

            if (!rename($temporaryFile, $destination)) {
                throw new \RuntimeException('No s\'ha pogut guardar la imatge al directori definitiu.');
            }
        } finally {
            $this->removeTemporaryFile($temporaryFile);
        }

        return $extension;
    }

    public function replace(
        string $sourcePath,
        string $fitxer,
        ImatgeTipus $tipusOriginal,
        string $extensionOriginal,
        ImatgeTipus $tipusNou,
    ): string {
        $extensionOriginal = $this->normalizeExtension($extensionOriginal);
        $extensionNova = $this->validateSource($sourcePath);
        $original = $this->filePath($fitxer, $tipusOriginal, $extensionOriginal);
        $backup = $this->backupPath($original);

        if (!is_file($original)) {
            throw new \RuntimeException('El fitxer original de la imatge no existeix.');
        }

        if (file_exists($backup)) {
            throw new \RuntimeException('Ja existeix un fitxer de recuperació pendent.');
        }

        $directoryNou = $this->directoryFor($tipusNou);
        $this->ensureDirectoryExists($directoryNou);
        $nou = $this->filePath($fitxer, $tipusNou, $extensionNova);

        if ($original !== $nou && file_exists($nou)) {
            throw new \RuntimeException('Ja existeix un fitxer amb aquest identificador al directori de destí.');
        }

        $temporaryFile = $this->createTemporaryFile($directoryNou);

        try {
            if (!copy($sourcePath, $temporaryFile)) {
                throw new \RuntimeException('No s\'ha pogut preparar la nova imatge.');
            }

            $this->setFilePermissions($temporaryFile);

            if (!rename($original, $backup)) {
                throw new \RuntimeException('No s\'ha pogut protegir el fitxer original.');
            }

            if (!rename($temporaryFile, $nou)) {
                if (!rename($backup, $original)) {
                    throw new \RuntimeException('No s\'ha pogut instal·lar la nova imatge ni recuperar l\'original.');
                }

                throw new \RuntimeException('No s\'ha pogut instal·lar la nova imatge.');
            }
        } finally {
            $this->removeTemporaryFile($temporaryFile);
        }

        return $extensionNova;
    }

    public function commitReplacement(string $fitxer, ImatgeTipus $tipusOriginal, string $extensionOriginal): void
    {
        $extensionOriginal = $this->normalizeExtension($extensionOriginal);
        $original = $this->filePath($fitxer, $tipusOriginal, $extensionOriginal);
        $backup = $this->backupPath($original);

        if (!file_exists($backup)) {
            return;
        }

        if (!is_file($backup) || !unlink($backup)) {
            throw new \RuntimeException('No s\'ha pogut eliminar el fitxer de recuperació.');
        }
    }

    public function rollbackReplacement(
        string $fitxer,
        ImatgeTipus $tipusOriginal,
        string $extensionOriginal,
        ImatgeTipus $tipusNou,
        string $extensionNova,
    ): void {
        $extensionOriginal = $this->normalizeExtension($extensionOriginal);
        $extensionNova = $this->normalizeExtension($extensionNova);
        $original = $this->filePath($fitxer, $tipusOriginal, $extensionOriginal);
        $nou = $this->filePath($fitxer, $tipusNou, $extensionNova);
        $backup = $this->backupPath($original);

        if (!is_file($backup)) {
            throw new \RuntimeException('No existeix el fitxer de recuperació de la imatge.');
        }

        if (file_exists($nou) && (!is_file($nou) || !unlink($nou))) {
            throw new \RuntimeException('No s\'ha pogut eliminar la nova imatge durant la recuperació.');
        }

        if (!rename($backup, $original)) {
            throw new \RuntimeException('No s\'ha pogut recuperar el fitxer original de la imatge.');
        }
    }

    public function move(
        string $fitxer,
        ImatgeTipus $tipusOriginal,
        ImatgeTipus $tipusNou,
        string $extension,
    ): void {
        $extension = $this->normalizeExtension($extension);
        $original = $this->filePath($fitxer, $tipusOriginal, $extension);
        $nou = $this->filePath($fitxer, $tipusNou, $extension);
        $backup = $this->backupPath($original);

        if ($original === $nou) {
            return;
        }

        if (!is_file($original)) {
            throw new \RuntimeException('El fitxer original de la imatge no existeix.');
        }

        if (file_exists($backup)) {
            throw new \RuntimeException('Ja existeix un fitxer de recuperació pendent.');
        }

        $directoryNou = $this->directoryFor($tipusNou);
        $this->ensureDirectoryExists($directoryNou);

        if (file_exists($nou)) {
            throw new \RuntimeException('Ja existeix un fitxer amb aquest identificador al directori de destí.');
        }

        $temporaryFile = $this->createTemporaryFile($directoryNou);

        try {
            if (!copy($original, $temporaryFile)) {
                throw new \RuntimeException('No s’ha pogut preparar el trasllat de la imatge.');
            }

            $this->setFilePermissions($temporaryFile);

            if (!rename($original, $backup)) {
                throw new \RuntimeException('No s’ha pogut protegir el fitxer original.');
            }

            if (!rename($temporaryFile, $nou)) {
                if (!rename($backup, $original)) {
                    throw new \RuntimeException('No s’ha pogut traslladar la imatge ni recuperar el fitxer original.');
                }

                throw new \RuntimeException('No s’ha pogut instal·lar la imatge al nou directori.');
            }
        } finally {
            $this->removeTemporaryFile($temporaryFile);
        }
    }

    public function commitMove(string $fitxer, ImatgeTipus $tipusOriginal, string $extension): void
    {
        $extension = $this->normalizeExtension($extension);
        $original = $this->filePath($fitxer, $tipusOriginal, $extension);
        $backup = $this->backupPath($original);

        if (!file_exists($backup)) {
            return;
        }

        if (!is_file($backup) || !unlink($backup)) {
            throw new \RuntimeException('No s’ha pogut eliminar la còpia de seguretat de la imatge.');
        }
    }

    public function rollbackMove(
        string $fitxer,
        ImatgeTipus $tipusOriginal,
        ImatgeTipus $tipusNou,
        string $extension,
    ): void {
        $extension = $this->normalizeExtension($extension);
        $original = $this->filePath($fitxer, $tipusOriginal, $extension);
        $nou = $this->filePath($fitxer, $tipusNou, $extension);
        $backup = $this->backupPath($original);

        if (!is_file($backup)) {
            throw new \RuntimeException('No existeix el fitxer de recuperació de la imatge.');
        }

        if (file_exists($nou) && (!is_file($nou) || !unlink($nou))) {
            throw new \RuntimeException('No s’ha pogut eliminar el fitxer del nou directori durant la recuperació.');
        }

        if (!rename($backup, $original)) {
            throw new \RuntimeException('No s’ha pogut recuperar el fitxer original de la imatge.');
        }
    }

    public function prepareDelete(string $fitxer, ImatgeTipus $tipus, string $extension): bool
    {
        $extension = $this->normalizeExtension($extension);
        $original = $this->filePath($fitxer, $tipus, $extension);
        $backup = $this->deleteBackupPath($original);

        if (file_exists($backup)) {
            throw new \RuntimeException('Ja existeix un fitxer de recuperació pendent d\'eliminació.');
        }

        if (!file_exists($original)) {
            return false;
        }

        if (!is_file($original)) {
            throw new \RuntimeException('El fitxer de la imatge no és un fitxer vàlid.');
        }

        if (!rename($original, $backup)) {
            throw new \RuntimeException('No s\'ha pogut preparar l\'eliminació de la imatge.');
        }

        return true;
    }

    public function commitDelete(string $fitxer, ImatgeTipus $tipus, string $extension): void
    {
        $extension = $this->normalizeExtension($extension);
        $original = $this->filePath($fitxer, $tipus, $extension);
        $backup = $this->deleteBackupPath($original);

        if (!is_file($backup)) {
            throw new \RuntimeException('No existeix el fitxer de recuperació per confirmar l\'eliminació.');
        }

        if (!unlink($backup)) {
            throw new \RuntimeException('No s\'ha pogut eliminar definitivament el fitxer de la imatge.');
        }
    }

    public function rollbackDelete(string $fitxer, ImatgeTipus $tipus, string $extension): void
    {
        $extension = $this->normalizeExtension($extension);
        $original = $this->filePath($fitxer, $tipus, $extension);
        $backup = $this->deleteBackupPath($original);

        if (!is_file($backup)) {
            throw new \RuntimeException('No existeix el fitxer de recuperació per restaurar la imatge.');
        }

        if (file_exists($original)) {
            throw new \RuntimeException('No es pot restaurar la imatge perquè ja existeix el fitxer original.');
        }

        if (!rename($backup, $original)) {
            throw new \RuntimeException('No s’ha pogut restaurar el fitxer original de la imatge.');
        }
    }

    public function delete(string $fitxer, ImatgeTipus $tipus, string $extension): void
    {
        $extension = $this->normalizeExtension($extension);
        $filePath = $this->filePath($fitxer, $tipus, $extension);

        if (!file_exists($filePath)) {
            return;
        }

        if (!is_file($filePath) || !unlink($filePath)) {
            throw new \RuntimeException('No s’ha pogut eliminar el fitxer de la imatge.');
        }
    }

    private function validateSource(string $sourcePath): string
    {
        if (!is_file($sourcePath) || !is_readable($sourcePath)) {
            throw new \RuntimeException('El fitxer d’origen no existeix o no es pot llegir.');
        }

        $fileSize = filesize($sourcePath);

        if (false === $fileSize || $fileSize > self::MAX_FILE_SIZE) {
            throw new \RuntimeException('La imatge supera la mida màxima permesa de 2 MB.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($sourcePath);

        if (!is_string($mimeType) || !isset(self::ALLOWED_MIME_TYPES[$mimeType])) {
            throw new \RuntimeException('El format de la imatge no està permès.');
        }

        return self::ALLOWED_MIME_TYPES[$mimeType];
    }

    private function normalizeExtension(string $extension): string
    {
        $extension = strtolower(ltrim($extension, '.'));

        if (!in_array($extension, self::ALLOWED_MIME_TYPES, true)) {
            throw new \RuntimeException('L’extensió de la imatge no és vàlida.');
        }

        return $extension;
    }

    private function normalizeFitxer(string $fitxer): string
    {
        if (1 !== preg_match('/\A[a-zA-Z0-9]+(?:[-_][a-zA-Z0-9]+)*\z/', $fitxer)) {
            throw new \RuntimeException('El nom del fitxer de la imatge no és vàlid.');
        }

        return $fitxer;
    }

    private function createTemporaryFile(string $directory): string
    {
        $temporaryFile = tempnam($directory, '.imatge-');

        if (false === $temporaryFile) {
            throw new \RuntimeException('No s’ha pogut crear el fitxer temporal.');
        }

        return $temporaryFile;
    }

    private function setFilePermissions(string $filePath): void
    {
        if (!chmod($filePath, self::FILE_PERMISSIONS)) {
            throw new \RuntimeException('No s’han pogut establir els permisos del fitxer d’imatge.');
        }
    }

    private function removeTemporaryFile(string $temporaryFile): void
    {
        if (file_exists($temporaryFile) && !unlink($temporaryFile)) {
            throw new \RuntimeException('No s’ha pogut eliminar el fitxer temporal.');
        }
    }

    private function backupPath(string $originalPath): string
    {
        return $originalPath.'.backup';
    }

    private function directoryFor(ImatgeTipus $tipus): string
    {
        return $this->rootPath
            .DIRECTORY_SEPARATOR
            .self::DIRECTORIS[$tipus->value];
    }

    private function filePath(string $fitxer, ImatgeTipus $tipus, string $extension): string
    {
        $fitxer = $this->normalizeFitxer($fitxer);

        return $this->directoryFor($tipus)
            .DIRECTORY_SEPARATOR
            .$fitxer
            .'.'
            .$extension;
    }

    private function ensureDirectoryExists(string $directory): void
    {
        if (!is_dir($directory)) {
            if (!mkdir($directory, 0750, true) && !is_dir($directory)) {
                throw new \RuntimeException('No s’ha pogut crear el directori de les imatges.');
            }
        }

        if (!is_writable($directory)) {
            throw new \RuntimeException('El directori de les imatges no té permisos d’escriptura.');
        }
    }

    private function deleteBackupPath(string $originalPath): string
    {
        return $originalPath.'.delete-backup';
    }
}
