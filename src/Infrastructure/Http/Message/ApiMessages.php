<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Message;

final class ApiMessages
{
    /**
     * @var array<string, string>
     */
    private const SUCCESS = [
        'get' => 'Obtenció de dades correctament.',
        'create' => 'Registre creat correctament.',
        'createUser' => "El Registre del nou usuari s'ha creat correctament. Ara pots fer login amb les teves dades d'usuari.",
        'update' => 'Registre actualitzat correctament.',
        'delete' => 'Registre eliminat amb èxit.',
        'default' => 'Operació realitzada correctament.',
        'loginOk' => 'Has iniciat sessió correctament. Redirigint...',
    ];

    /**
     * @var array<string, string>
     */
    private const ERROR = [
        'not_found' => "No s'ha trobat el registre sol·licitat.",
        'validacio' => 'Hi ha errors de validació en les dades.',
        'save' => "No s'ha pogut desar el registre.",
        'delete' => 'Error en intentar eliminar el registre.',
        'default' => "S'ha produït un error en el procés.",
        'errorBD' => "S'ha produït un error a la base de dades.",
        'errorEndPoint' => 'Aquesta operació no és vàlida.',
        'duplicat' => 'Ja existeix un valor a la base de dades amb el mateix nom.',
        'privacitat' => 'Cal acceptar la política de privacitat.',
        'email_duplicat' => 'Aquest correu electrònic ja està registrat.',
        'missatge_ja_paperera' => 'El missatge ja es troba a la paperera.',
        'internal' => "S'ha produït un error intern.",
    ];

    public static function success(string $key): string
    {
        return self::SUCCESS[$key] ?? self::SUCCESS['default'];
    }

    public static function error(string $key): string
    {
        return self::ERROR[$key] ?? self::ERROR['default'];
    }
}
