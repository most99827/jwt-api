<?php

namespace App\Enums;

enum InvoiceType: string
{
    case CASH   = 'CASH';
    case CREDIT = 'CREDIT';
}
