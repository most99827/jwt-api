<?php

namespace App\Models\Order;

use Illuminate\Database\Eloquent\Model;

class OrderLines extends Model
{
    protected $table = 'fs_order_lines';

    protected $primaryKey = 'line_id';

    protected $guarded = [];
}
