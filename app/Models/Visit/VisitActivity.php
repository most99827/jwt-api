<?php

namespace App\Models\visit;

use Illuminate\Database\Eloquent\Model;

class VisitActivity extends Model
{
    protected $table = 'fs_visit_activities';

    protected $primaryKey = 'id';

    protected $guarded = [];
}
