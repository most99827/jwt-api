<?php

namespace App\Enums;

enum VisitStatus: string
{
    case IN_PROGRESS = 'IN_PROGRESS';
    case WON = 'WON';
    case LOST = 'LOST';
    case CANCELLED = 'CANCELLED';
}
