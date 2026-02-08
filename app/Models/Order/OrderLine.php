<?php

namespace App\Models\Order;

use Illuminate\Database\Eloquent\Model;

class OrderLine extends Model
{
    protected $table = 'fs_sales_order_lines';

    protected $primaryKey = 'line_id';

    protected $guarded = [];
}
