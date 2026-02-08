<?php

namespace App\Enums;

enum VisitActivity: string
{
    case ORDER     = 'ORDER';
    case RETURN    = 'RETURN';
    case COLLECTION    = 'COLLECTION';
}
