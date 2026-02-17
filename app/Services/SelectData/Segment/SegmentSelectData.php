<?php declare(strict_types=1);

namespace App\Services\SelectData\Segment;

use App\Services\SelectData\SelectDataSharedLogic;
use Illuminate\Support\Facades\DB;

class SegmentSelectData extends SelectDataSharedLogic
{
    protected function getQuery(): object
    {
        return DB::table('fs_i_lkp_sales_segments')
            ->join('fs_rep_segments', function ($join) {
                $join->on('fs_rep_segments.segment_id', '=', 'fs_i_lkp_sales_segments.segment_id')
                    ->where('fs_rep_segments.salesrep_id', auth()->user()->salesrep_id)
                    ->where('fs_rep_segments.is_active', 'Y');
            });
    }

    protected function getFilters(): array
    {
        return [
            'fs_i_lkp_sales_segments.segment_code',
            'fs_i_lkp_sales_segments.segment_name'
        ];
    }

    protected function getSelectColumns(): array
    {
        return [
            'fs_i_lkp_sales_segments.segment_code',
            'fs_i_lkp_sales_segments.segment_name',
        ];
    }

    protected function transformData($records): array
    {
        return $records->map(function ($record) {
            return [
                'id' => $record->segment_code,
                'text' => $record->segment_code.'-'.$record->segment_name
            ];
        })->toArray();
    }
}
