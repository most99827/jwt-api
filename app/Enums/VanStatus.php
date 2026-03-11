<?php

namespace App\Enums;

enum VanStatus : string
{
    case AVAILABLE = 'AVAILABLE';
    case MAINTAINED = 'MAINTAINED';
    case HOLD = 'HOLD';
    case ASSIGNED = 'ASSIGNED';
    case ACTIVE = 'Active';
}
