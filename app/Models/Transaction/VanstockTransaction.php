<?php

namespace App\Models\Transaction;

use Illuminate\Database\Eloquent\Model;

class VanstockTransaction extends Model
{
    protected $table = 'fs_van_stock_transaction';

    protected $primaryKey = 'id';

    protected $guarded = [];

    public $timestamps = false;
}
