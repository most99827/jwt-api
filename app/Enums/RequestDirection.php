<?php

namespace App\Enums;

enum RequestDirection: string
{
    case LOAD   = 'LOAD';
    case UNLOAD = 'UNLOAD';
}
