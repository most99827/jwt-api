<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'fs_i_lkp_products';

    protected $primaryKey = 'product_id';

    protected $guarded = ['product_id'];

}
