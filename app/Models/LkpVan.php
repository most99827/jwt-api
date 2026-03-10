<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LkpVan extends Model
{
    protected $table = 'fs_i_lkp_vans';

    protected $guarded = ['van_id'];
}
