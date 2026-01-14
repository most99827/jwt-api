<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Van extends Model
{
    protected $table = 'fs_van_salesreps';

    protected $primaryKey = 'id';

    protected $guarded = ['id'];

}
