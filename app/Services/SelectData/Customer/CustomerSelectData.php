<?php declare(strict_types=1);

namespace App\Services\SelectData\Customer;

use App\Services\SelectData\SelectDataSharedLogic;
use Illuminate\Support\Facades\DB;

class CustomerSelectData extends SelectDataSharedLogic
{
    protected function getQuery(): object
    {
        return DB::table('fs_i_lkp_customers');
    }

    protected function getFilters(): array
    {
        return [
            'customer_code',
            'customer_name'
        ];
    }

    protected function getSelectColumns(): array
    {
        return [
            'customer_id',
            'customer_code',
            'customer_name'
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
