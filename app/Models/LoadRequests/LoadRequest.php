<?php

namespace App\Models\LoadRequests;
use Illuminate\Database\Eloquent\Model;

class LoadRequest extends Model
{
    /**
     * @var string
     */
    public $table = 'fs_requests';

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
}
