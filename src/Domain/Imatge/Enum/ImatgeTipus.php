<?php

declare(strict_types=1);

namespace App\Domain\Imatge\Enum;

enum ImatgeTipus: string
{
    case Persona = 'persona';
    case BibliotecaLlibre = 'biblioteca-llibre';
    case HistoriaImatge = 'historia-imatge';
    case HistoriaEsdeveniment = 'historia-esdeveniment';
    case HistoriaCurs = 'historia-curs';
    case HistoriaOrganitzacio = 'historia-organitzacio';
    case CinemaSerie = 'cinema-serie';
    case CinemaPelicula = 'cinema-pelicula';
    case Viatge = 'viatge';
    case HistoriaMapa = 'historia-mapa';
    case Blog = 'blog';
    case HistoriaInfografia = 'historia-infografia';
    case HistoriaCronologia = 'historia-cronologia';
    case ViatgeEspai = 'viatge-espai';
    case UsuarisAvatar = 'usuaris-avatar';
    case Icones = 'icones';
    case LogosEmpreses = 'logos-empreses';
    case GaleriaImatges = 'galeria-imatges';
}
