<?php

namespace App\Enums;

enum SoStatus: string
{
    case DRAFT     = 'DRAFT';
    case BOOKED    = 'BOOKED';
    case SHIPPED   = 'SHIPPED';
    case RETURNED  = 'RETURNED';
    case CANCELLED = 'CANCELLED';
}
