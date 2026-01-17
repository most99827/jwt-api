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
    protected function lookupType(Builder $builder, string $lookupType, string $lookupCode = null): void
    {
        $builder
            ->where('lookup_type', $lookupType)
            ->when($lookupCode, function (Builder $builder) use ($lookupCode) {
                $builder->where('lookup_code', $lookupCode);
            });
    }
}
