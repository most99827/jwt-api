<?php

namespace App\Repositories\Visit;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class VisitRepository
{
    public function getSalesActivities()
    {
        return  DB::table('FS_LKP_SALES_ACTIVITIES')
            ->where([
                'is_main_activity' => 'N',
                'status' => 'A'
            ])
            ->where('begin_date', '<=', Carbon::now()->format('Y-m-d'))
            ->where('end_date', '>=', Carbon::now()->format('Y-m-d'))
            ->get(['activity_code']);
    }
}
