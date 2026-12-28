<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Database;

final class Tables
{
    // Geografia
    public const PAISOS = 'db_geo_paisos';
    public const CIUTATS = 'db_geo_ciutats';

    // Usuaris
    public const USUARIS = 'db_usuaris';

    // Imatges
    public const IMATGES = 'db_img';

    // Personas
    public const PERSONES = 'db_persones';
    public const PERSONES_GRUPS = 'db_persones_grups';
    public const PERSONES_GRUPS_RELACIONS = 'db_persones_grups_relacions';
}
