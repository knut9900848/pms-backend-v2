<?php

namespace App\Enums;

enum PunchScope: string
{
    case STRUCTURE = 'STRL';
    case PIPING = 'PIPING';
    case MECHANICAL = 'MECH';
    case INSTRUMENTATION = 'INST';
    case PAINTING = 'PGT';
    case SCAFFOLD = 'SCAFLD';
    case GENERAL = 'GEN';
    case INSULATION = 'INSUL';
    case CLEARED = 'ETC';
}
