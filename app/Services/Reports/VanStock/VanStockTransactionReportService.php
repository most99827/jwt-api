<?php

namespace App\Services\Reports\VanStock;

use App\Enums\RequestStatus;
use App\Enums\RequestDirection;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\Builder;
use App\Services\Reports\ReportDataTableSharedLogic;

class VanStockTransactionReportService extends ReportDataTableSharedLogic
{
    protected function getQuery(): Builder
    {
        return DB::table('fs_van_stock_transaction as vst')
            ->join('fs_request_lines as lines', 'lines.line_id', '=', 'vst.module_line_id')
            ->join('fs_requests as fsRequests', 'fsRequests.request_id', '=', 'vst.module_id')
            ->join('fs_van_stock as van', 'van.stock_id', '=', 'vst.stock_id')
            ->joinSub(function ($query) {
                $query->from('fs_requests')->select('request_id', 'request_num','salesrep_id')->distinct();
            }, 'fr', 'fr.request_id', '=', 'lines.request_id')
            ->joinSub(function ($query) {
                $query->from('fs_i_lkp_products')->select('product_id', 'product_code', 'product_name')->distinct();
            }, 'filp', 'filp.product_id', '=', 'lines.product_id')
            ->join('fs_i_lkp_vans as filv', 'filv.van_id', '=', 'lines.van_id')
            ->join('fs_i_lkp_warehouses as filw', 'filw.warehouse_id', '=', 'lines.warehouse_id')
            ->leftJoin('fs_lookups as fl', 'fl.lookup_id', '=', 'lines.reason')
            ->leftJoin('fs_i_lkp_salesreps as fils','fr.salesrep_id','=','fils.salesrep_id');
    }
    protected function getFilters(): array
    {
        return [
            'request_direction' => function ($query, $requestDirection) {
                return $query->where('vst.module_name', $requestDirection);
            },
            
            'request_type' => function ($query, $requestType) {
                return $query->where('fsRequests.request_type', $requestType);
            },
            'source_code' => function ($query, $sourceCode) {
                return $query->where('vst.source_code', $sourceCode);
            },
            'van_code_search' => function ($query, $vanId) {
                return $query->where('filv.van_id', $vanId);
            },
            'product_search' => function ($query, $productId) {
                return $query->where('filp.product_id', $productId);
            },
            'warehouse_search' => function ($query, $warehouseId) {
                return $query->where('filw.warehouse_id', $warehouseId);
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
            'fr.request_num',
            'filv.van_code',
            'filp.product_code',
            'filp.product_name',
            'filw.warehouse_name',
            'vst.module_name',
            'vst.module_id',
            db::raw('count(*) over (partition by vst.module_id) as request_transaction_count'),
            'vst.module_line_id',
            'lines.status as line_status',
            'vst.prim_uom_qty',
            'vst.sec_uom_qty',
            'fl.lookup_code as reason',
            'fils.salesrep_name',
            'fsRequests.request_type',
            'vst.source_code',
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
            $status = RequestStatus::tryFrom($record->line_status);
            $direction = RequestDirection::tryFrom($record->module_name);
            return [
                'request_num'               => $record->request_num,
                'request_type'              => $record->request_type,
                'source_code'               => $record->source_code,
                'total_lines_in_request'    => $record->request_transaction_count,
                'salesrep_name'             => $record->salesrep_name,
                'van_code'                  => $record->van_code,
                'product_code'              => $record->product_code,
                'product_name'              => $record->product_name,
                'warehouse_name'            => $record->warehouse_name,
                'module_name'               => $direction ? $direction->mapped() : $record->module_name,
                'status'                    => $status ? $status->mapped() : $record->line_status,
                'reason'                    => $record->reason,
                'prim_qty'                  => $record->prim_uom_qty,
                'sec_qty'                   => $record->sec_uom_qty,
            ];
        });
    }
}
