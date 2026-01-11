<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestLine extends Model
{
    protected $table = 'fs_i_lkp_request_lines';

    protected $primaryKey = 'line_id';

    protected $guarded = ['line_id'];

}
