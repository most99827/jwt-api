<?php

namespace App\Models\Collection;

use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    protected $table = 'fs_collections';

    protected $primaryKey = 'receipt_id';

    protected $guarded = ['receipt_id'];
}
