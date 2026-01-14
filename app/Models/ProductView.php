<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductView extends Model
{
    protected $table = 'v_products';

    protected $primaryKey = 'product_id';
}
