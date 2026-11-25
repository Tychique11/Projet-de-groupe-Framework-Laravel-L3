<?php

namespace App\Enums;

enum SessionPv: string
{
    case Normale = 'normale';
    case Rattrapage = 'rattrapage';

    public function libelle(): string
    {
        return match ($this) {
            self::Normale => 'Session normale',
            self::Rattrapage => 'Rattrapage',
        };
    }
}