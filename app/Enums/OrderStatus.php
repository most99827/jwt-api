<?php

namespace App\Enums;

enum OrderStatus: string
{
    case DRAFT     = 'DRAFT';
    case BOOKED    = 'BOOKED';
    case SHIPPED   = 'SHIPPED';
    case RETURNED  = 'RETURNED';
    case CANCELLED = 'CANCELLED';
}
