<?php

namespace App\Services\SelectData\Customer;

use App\Services\SelectData\SelectDataSharedLogic;
use App\Models\SalesPerson\CustomerSiteLookup;

class AllCustomerSitesSelectData extends SelectDataSharedLogic
{
    protected function getQuery(): object
    {
        return CustomerSiteLookup::query();
    }

    protected function getFilters(): array
    {
        return [
            'site_name',
        ];
    }

    protected function getSelectColumns(): array
    {
        return [
            'site_id',
            'site_name',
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
