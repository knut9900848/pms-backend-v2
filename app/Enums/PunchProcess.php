<?php

namespace App\Enums;

enum PunchProcess: int
{
    case BEFORE_START = 1;
    case IN_PROGRESS = 2;
    case UNDER_INSPECTION = 3;
    case CLEARED = 4;
}
