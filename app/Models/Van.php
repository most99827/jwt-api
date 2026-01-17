<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int|null $warehouse_id
 * @property int|null $van_id
 */
class Van extends Model
{
    protected $table = 'fs_van_salesreps';

    protected $primaryKey = 'id';

    protected $guarded = ['id'];
}
