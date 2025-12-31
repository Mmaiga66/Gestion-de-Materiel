<?php

namespace App\Enum;

enum StateMateriel:string
{
    //
    case Disponible = 'Disponible';
    case En_Cours = 'En Cours';
}
enum StatesMateriel:string
{
    //
    case Neuf = 'Neuf';
    case Arrivage = 'Arrivage';
    case Endommagé = 'Endommagé';
    case Perdue = 'Perdue';
}

enum StatDemande:string
{
    //
    
    case travail_quotidien = 'travail_quotidien';
    case Arrivage = 'defaillance_materiel';
    case Endommagé = 'defaillance_machine';
    case Perdue = 'securite_confort';
    case evolution_poste = 'evolution_poste';
    case nouvel_employe = 'nouvel_employe';
    case performance_innovation = 'performance_innovation';
}
enum StatRetour: string
{
    case Bon = 'Bon';
    case Endommage = 'Endommagé';
    case Perdue = 'Perdue';
    case Incertains = 'Incertains';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

