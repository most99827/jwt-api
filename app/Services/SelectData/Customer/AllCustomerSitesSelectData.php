<?php

namespace App\Services\SelectData\Customer;

use App\Services\SelectData\SelectDataSharedLogic;
use Illuminate\Support\Facades\DB;

class AllCustomerSitesSelectData extends SelectDataSharedLogic
{
    protected function getQuery(): object
    {
        return DB::table('fs_i_lkp_customer_sites')
            ->join('fs_rep_customers', function ($join) {
                $join->on('fs_i_lkp_customer_sites.site_id', '=', 'fs_rep_customers.site_id')
                    ->where('fs_rep_customers.salesrep_id', '=', auth('api')->user()->salesrep_id)
                    ->where('fs_rep_customers.is_active', '=', 'Y')
                    ->whereNull('fs_rep_customers.end_date');
            })
            ->distinct();
    }

    protected function getFilters(): array
    {
        return [
            'fs_i_lkp_customer_sites.site_name',
        ];
    }

    protected function getSelectColumns(): array
    {
        return [
            'fs_i_lkp_customer_sites.site_id',
            'fs_i_lkp_customer_sites.site_name',
        ];
    }

    protected function transformData($records): array
    {
        return $records->map(function ($record) {
            return [
                'id'              => $record->site_id,
                'text'            => $record->site_name,
            ];
        })->toArray();
    }
}
