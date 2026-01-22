<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SalesRequest extends Model
{
    protected $table = 'fs_requests';

    protected $primaryKey = 'request_id';

    protected $guarded = [''];

    protected static function booted(): void
    {
        static::creating(function ($request) {
            $request->created_by = Auth::id();
            $request->updated_by = Auth::id();
        });

        static::created(function ($request) {
            DB::table('fs_request_status_log')->insert([
                'request_id' => $request->request_id,
                'status' => $request->status,
                'created_by' => auth()->id(),
                'created_at' => now()
            ]);
        });
    }
}
