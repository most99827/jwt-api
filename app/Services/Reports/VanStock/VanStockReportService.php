<?php

declare(strict_types=1);

namespace App\Services\Reports\VanStock;

use App\Services\Reports\ReportDataTableSharedLogic;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use App\Enums\SourceCode;

class VanStockReportService extends ReportDataTableSharedLogic
{
    protected function getQuery(): Builder
    {
        return DB::table('v_van_stock')
            ->where('v_van_stock.warehouse_id', auth()->user()->van->warehouse_id)
            ->where('v_van_stock.salesrep_id', auth()->user()->salesrep_id)
            ->where('v_van_stock.source_code', SourceCode::WAREHOUSE->value)
            ->join('fs_i_lkp_products', function ($join) {
                $join->on('fs_i_lkp_products.product_id', '=', 'v_van_stock.product_id')
                    ->on('fs_i_lkp_products.warehouse_id', '=', 'v_van_stock.warehouse_id');
            });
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
            'v_van_stock.product_code',
            'v_van_stock.product_name',
            'v_van_stock.inv_category',
            'v_van_stock.prim_quantity',
            'v_van_stock.sec_quantity',
            'v_van_stock.prim_uom_code',
            'v_van_stock.sec_uom_code',
            'fs_i_lkp_products.min_sec_qnty',
            'fs_i_lkp_products.min_quantity',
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
        ]);
    }

    protected function transformData($records)
    {
        return $records->transform(function ($record) {
            return [
                'product_code' => $record->product_code,
                'product_name' => $record->product_name,
                'inv_category' => $record->inv_category,
                'prim_quantity' => $record->prim_quantity,
                'sec_quantity' => $record->sec_quantity,
                'prim_uom_code' => $record->prim_uom_code,
                'sec_uom_code' => $record->sec_uom_code,
                'min_sec_qnty' => $record->min_sec_qnty,
                'min_quantity' => $record->min_quantity,
            ];
        });
    }
}
