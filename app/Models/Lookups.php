<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Lookups extends Model
{
    protected $table = 'fs_lookups';

    protected $primaryKey = 'lookup_id';

    protected $guarded = ['lookup_id'];

    #[Scope]
    protected function lookupType(Builder $builder, string $lookupType, string $lookupCode): void
    {
        $builder->where([
            ['lookup_type', $lookupType],
            ['lookup_code', $lookupCode]
        ]);
    }

    #[Scope]
    protected function reasons(Builder $builder): void
    {
        $builder->where('lookup_type', 'ORDER_RETURN_REASON')->select('lookup_code');
    }
}
