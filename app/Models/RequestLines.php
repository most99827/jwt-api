<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestLines extends Model
{
    protected $table = 'fs_i_lkp_request_lines';
    protected $primaryKey = 'line_id';
    public $incrementing = false;

    protected $fillable = [
        'line_id','line_num', 'request_id', 'product_id', 'van_id',
        'warehouse_id', 'quantity', 'uom_id', 'subinventory_id',
        'status', 'origin','created_by','updated_by'
    ];
}

