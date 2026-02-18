<?php

declare(strict_types=1);

namespace App\Services\SelectData\SalesPerson;

use App\Services\SelectData\SelectDataSharedLogic;
use App\Models\SalesPerson\SalesPerson;

class SalesPersonRequestSelectData extends SelectDataSharedLogic
{
    protected function getQuery(): object
    {
        return SalesPerson::query();
    }

    protected function getFilters(): array
    {
        return [
            'fs_i_lkp_salesreps.salesrep_name',
            'fs_i_lkp_salesreps.email',
        ];
    }

    protected function getSelectColumns(): array
    {
        return [
            'fs_i_lkp_salesreps.salesrep_name',
            'fs_i_lkp_salesreps.salesrep_id',
        ];
    }

    protected function transformData($records): array
    {
        return $records->map(function ($record) {
            return [
                'id'              => $record->salesrep_id,
                'text'            => $record->salesrep_name,
            ];
        })->toArray();
    }
}
