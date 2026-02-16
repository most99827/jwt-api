<?php

namespace App\Enums;

enum SourceCode: string
{
    case WAREHOUSE = 'WAREHOUSE';
    case CUSTOMER = 'CUSTOMER';
    private function mapped()
    {
        return match ($this) {
            self::WAREHOUSE => 'Warehouse',
            self::CUSTOMER => 'Customer',
        };
    }
}
