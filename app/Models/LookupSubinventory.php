<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LookupSubinventory extends Model
{
    protected $table = 'fs_i_lkp_subinventories';

    protected $primaryKey = 'subinventory_id';

    public $timestamps = false;

    protected $guarded = [];
}
