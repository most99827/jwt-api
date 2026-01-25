<?php declare(strict_types=1);

namespace App\Services\SelectData\Product;

use App\Services\SelectData\SelectDataSharedLogic;
use App\Models\Product;

class ProductSelectData extends SelectDataSharedLogic
{
    protected function getQuery(): object
    {
        return Product::where('warehouse_id',auth('api')->user()->van()->first()->warehouse_id);
    }

    protected function getFilters(): array
    {
        return [
            'product_name',
            'product_code'
        ];
    }

    protected function getSelectColumns(): array
    {
        return [
            'product_id',
            'product_name',
            'product_code'
        ];
    }

    protected function transformData($records): array
    {
        return $records->map(function ($record) {
            return [
                'id'    => $record->product_id,
                'text'  => $record->product_name .'-'. $record->product_code,
            ];
        })->toArray();
    }
}
