<?php

namespace App\Enums;

enum StockSource: string
{
    case CUSTOMER  = 'CUSTOMER';
    case WAREHOUSE = 'WAREHOUSE';
}
