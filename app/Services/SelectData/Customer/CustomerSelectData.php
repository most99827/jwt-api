<?php declare(strict_types=1);

namespace App\Services\SelectData\Customer;

use App\Services\SelectData\SelectDataSharedLogic;
use Illuminate\Support\Facades\DB;

class CustomerSelectData extends SelectDataSharedLogic
{
    protected function getQuery(): object
    {
        return DB::table('fs_i_lkp_customers')
            ->join('fs_rep_customers',function ($join) {
                $join->on('fs_i_lkp_customers.customer_id', '=', 'fs_rep_customers.customer_id')
                    ->where('fs_rep_customers.salesrep_id', '=', auth()->user()->salesrep_id);
            });
    }

    protected function getFilters(): array
    {
        return [
            'fs_i_lkp_customers.customer_code',
            'fs_i_lkp_customers.customer_name'
        ];
    }

    protected function getSelectColumns(): array
    {
        return [
            'fs_i_lkp_customers.customer_id',
            'fs_i_lkp_customers.customer_code',
            'fs_i_lkp_customers.customer_name'
        ];
    }

    protected function transformData($records): array
    {
        return $records->map(function ($record) {
            return [
                'id'    => $record->customer_id,
                'text'  => $record->customer_name .'-'. $record->customer_code,
            ];
        })->toArray();
    }
}
