<?php

namespace App\Enum;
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