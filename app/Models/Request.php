<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    protected $table = 'fs_i_lkp_requests';

    protected $primaryKey = 'request_id';

    protected $guarded = ['request_id'];

}
