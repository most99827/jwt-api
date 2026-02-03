<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $table = 'fs_sales_visits';

    protected $primaryKey = 'visit_id';

    protected $guarded = ['visit_id'];
}
