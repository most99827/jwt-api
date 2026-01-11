<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Van extends Model
{
    protected $table = 'FS_VAN_SALESREPS';

    protected $primaryKey = 'id';

    protected $guarded = ['id'];

}
