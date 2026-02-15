<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Van extends Model
{
    protected $table = 'fs_van_salesreps';

    protected $primaryKey = 'id';

    protected $guarded = ['id'];

    public function mainInventory(): BelongsTo
    {
        return $this->belongsTo(LookupSubinventory::class, 'warehouse_id', 'warehouse_id')
            ->where('subinventory_code', 'Main');
    }
}
