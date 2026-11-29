<?php

namespace App\Enums;

enum Cycle: string
{
    case Bts = 'BTS';
    case Dtss = 'DTSS';
    case Licence = 'LICENCE';
    case LicencePro = 'LICENCE_PRO';
    case Master = 'MASTER';
    case AncienCycle = 'ANCIEN_CYCLE';

    public function libelle(): string
    {
        return match ($this) {
            self::Bts => 'BTS',
            self::Dtss => 'DTSS',
            self::Licence => 'Licence',
            self::LicencePro => 'Licence professionnelle',
            self::Master => 'Master',
            self::AncienCycle => 'Ancien cycle (avant LMD)',
        };
    }
}
