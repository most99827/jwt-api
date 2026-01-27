<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LkpCustomer extends Model
{
    protected $table = 'fs_i_lkp_customers';

    protected $primaryKey = 'customer_id';

    protected $guarded = ['customer_id'];
}
