<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait ToggleFieldTrait
{
    public function scopeIsActive(Builder $query): void
    {
        $query->where(with(new static)->getTable().'.active_flag', 1);
    }
}
