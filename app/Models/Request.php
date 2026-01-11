<?php declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Request extends Model
{
    protected $table = 'fs_i_lkp_requests';

    protected $primaryKey = 'request_id';

    protected $guarded = [''];

    protected static function booted(): void
    {
        static::creating(function ($request) {
            $request->created_by = Auth::id() ?? 2000_000;
            $request->updated_by = Auth::id() ?? 2000_000;
        });
    }

}
