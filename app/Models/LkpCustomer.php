<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Order\SalesOrder;

class LkpCustomer extends Model
{
    protected $table = 'fs_i_lkp_customers';

    protected $primaryKey = 'customer_id';

    protected $guarded = ['customer_id'];

    public function lastOrder()
    {
        return $this->hasOne(SalesOrder::class, 'customer_id', 'customer_id')->latestOfMany('order_id');
    }
}
