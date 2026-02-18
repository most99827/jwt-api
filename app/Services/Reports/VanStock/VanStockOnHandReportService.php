<?php

namespace App\Services\Reports\VanStock;

use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\Builder;
use App\Services\Reports\ReportDataTableSharedLogic;

class VanStockOnHandReportService extends ReportDataTableSharedLogic
{

    protected function getQuery(): Builder
    {
        return DB::table('v_van_stock')
            ->join('fs_i_lkp_vans as vans', 'v_van_stock.van_id', '=', 'vans.van_id')
            ->join('fs_i_lkp_warehouses as warehouses', 'v_van_stock.warehouse_id', '=', 'warehouses.warehouse_id');
    }

    protected function getFilters(): array
    {
        return [
            'van_code_search' => function ($query, $vanId) {
                return $query->where('v_van_stock.van_id', $vanId);
            },
            'source_code_search' => function ($query, $sourceCode) {
                return $query->where('v_van_stock.source_code', $sourceCode);
            },
            
            'product_search' => function ($query, $productId) {
                return $query->where('v_van_stock.product_id', $productId);
            },
            'warehouse_search' => function ($query, $warehouseId) {
                return $query->where('v_van_stock.warehouse_id', $warehouseId);
            },
        ];
    }

    public function applyFilters(array $filters, $query): Builder
    {

        foreach ($filters as $input => $filter) {
            $query->when($this->existInputVal(request()->input($input)), function ($query) use ($filter, $input) {
                is_callable($filter)
                    ? $filter($query, request()->input($input))
                    : $query->where($filter, request()->input($input));
            });
        }

        return $query;
    }

    protected function getSelectColumns(): array
    {
        return [
            'v_van_stock.van_id',
            'vans.van_code',
            'vans.van_type',
            'v_van_stock.source_code',
            'vans.description as van_description',
            'v_van_stock.warehouse_id',
            'warehouses.warehouse_name',
            'warehouses.address as warehouse_address',
            'v_van_stock.product_code',
            'v_van_stock.product_name',
            'v_van_stock.prim_quantity',
            'v_van_stock.sec_quantity',
            'v_van_stock.prim_uom_code',
            'v_van_stock.sec_uom_code',
            'v_van_stock.inv_category',
            'v_van_stock.item_status',
            'v_van_stock.from_uom_code',
            'v_van_stock.to_uom_code',
            'v_van_stock.conversion_rate',
        ];
    }

    private function existInputVal($value): bool
    {
        return !in_array($value, ["0", "all"]) && $value != null;
    }

    public function getReportCount(): JsonResponse
    {
        $query = $this->applyFilters($this->getFilters(), $this->getQuery());
        $rowCount = $query->select(DB::raw('COUNT(1) as count_rows'))->value('count_rows') ?? 0;
        
        return response()->json([
            'count_rows' => $rowCount,
            'success' => true,
        ], 200);
    }

    protected function transformData($records)
    {
        return $records->transform(function ($record) {
            return [
                'van_code' => $record->van_code,
                'van_type' => $record->van_type,
                'source_code' => $record->source_code,
                'van_description' => $record->van_description,
                'warehouse_name' => $record->warehouse_name,
                'warehouse_address' => $record->warehouse_address,
                'product_code' => $record->product_code,
                'product_name' => $record->product_name,
                'prim_quantity' => $record->prim_quantity,
                'sec_quantity' => $record->sec_quantity,
                'prim_uom_code' => $record->prim_uom_code,
                'sec_uom_code' => $record->sec_uom_code,
                'inv_category' => $record->inv_category,
                'item_status' => $record->item_status,
                'from_uom_code' => $record->from_uom_code,
                'to_uom_code' => $record->to_uom_code,
                'conversion_rate' => $record->conversion_rate,
            ];
        });
    }
}
