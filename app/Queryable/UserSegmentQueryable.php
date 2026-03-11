<?php

declare(strict_types=1);

namespace App\Queryable;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final readonly class UserSegmentQueryable
{
    public function get(): Collection
    {
        return DB::table('fs_i_lkp_sales_segments')
            ->select('fs_i_lkp_sales_segments.segment_code','fs_i_lkp_sales_segments.segment_name')
            ->join('fs_rep_segments', function ($join) {
                $join->on('fs_rep_segments.segment_id', '=', 'fs_i_lkp_sales_segments.segment_id')
                    ->where('fs_rep_segments.salesrep_id', auth()->user()->salesrep_id)
                    ->where('fs_rep_segments.is_active', 'Y');
            })->get();
    }
}

