<?php

namespace App\Models\Order;

use Illuminate\Database\Eloquent\Model;

class SalesOrder extends Model
{
    protected $table = 'fs_sales_orders';

    protected $primaryKey = 'order_id';

    protected $guarded = [];
}
