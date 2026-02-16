<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Order\Order;
use App\Models\Visit\Visit;
use App\Models\Transaction\Transaction;
use Carbon\Carbon;
class LkpCustomerSite extends Model
{
    protected $table = 'fs_i_lkp_customer_sites';

    protected $primaryKey = 'site_id';

    protected $guarded = ['site_id'];

    public function customer()
    {
        return $this->belongsTo(LkpCustomer::class, 'customer_id', 'customer_id');
    }

    public function lastOrder()
    {
        return $this->hasOne(Order::class, 'site_id', 'site_id')->latestOfMany('order_id');
    }

    public function lastVisit()
    {
        return $this->hasOne(Visit::class, 'site_id', 'site_id')->latestOfMany('visit_id');
    }

    public function outstanding()
    {
        return $this->hasMany(Transaction::class, 'site_id', 'site_id')
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->where('remain_amount', '>', 0)
            ->whereDate('due_date', '<=', Carbon::now()->toDateString());
    }
}
