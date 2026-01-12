<?php

namespace App\Models\LoadRequests;

use App\Models\RequestLines;
use Illuminate\Database\Eloquent\Model;

class LoadRequest extends Model
{
    /**
     * @var string
     */
    public $table = 'fs_requests';
    protected $primaryKey = 'request_id';

    /**
     * @var string[]
     */
    protected $fillable = [
        'version_num',
        'supervisor_id',
        'salesrep_id',
        'van_id',
        'request_date',
        'request_type',
        'request_num',
        'warehouse_id',
        'subinventory_id',
        'status',
        'integrated',
        'reference_id',
        'direction',
        'is_latest',
        'created_by',
        'updated_by',
    ];

    /**
     * @return string[]
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function lines()
    {
        return $this->hasMany(RequestLines::class, 'request_id', 'request_id');
    }
}
