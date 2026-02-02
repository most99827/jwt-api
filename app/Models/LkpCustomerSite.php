<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LkpCustomerSite extends Model
{
    protected $table = 'fs_i_lkp_customer_sites';

    protected $primaryKey = 'site_id';

    protected $guarded = ['site_id'];

    public function customer()
    {
        return $this->belongsTo(LkpCustomer::class, 'customer_id', 'customer_id');
    }
}
