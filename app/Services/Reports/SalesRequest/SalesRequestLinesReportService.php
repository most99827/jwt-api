<?php

namespace App\Services\Reports\SalesRequest;

use App\Services\Reports\ReportDataTableSharedLogic;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use App\Enums\RequestDirection;
use App\Enums\RequestType;
use Carbon\Carbon;
use App\Enums\RequestStatus;

class SalesRequestLinesReportService extends ReportDataTableSharedLogic
{
    private string $reportType;

    public function __construct(string $reportType)
    {
        $this->reportType = $reportType;
    }

    protected function getSelectColumns(): array
    {
        return [
            'r.request_num as request_num',
            'product.product_code as product_code',
            'product.product_name as product_name',
            DB::raw('CASE WHEN l.piece_is_primary = 1 THEN l.secondary_qty ELSE l.primary_qty END as cartons'),
            DB::raw('CASE WHEN l.piece_is_primary = 1 THEN l.primary_qty ELSE l.secondary_qty END as pieces'),
            'salesperson.salesrep_name as salesperson_name',
            'r.request_date as request_date',
            'warehouse.warehouse_name as warehouse_name',
            'r.request_id as request_id',
            'l.version_num as version_num',
            'van.van_code as van_code',
            'r.status as status',
            'l.created_at as created_at',
            'creator.first_name as creator_first_name',
            'creator.last_name as creator_last_name',
            'reason_lookup.meaning as reason',
            DB::raw("(SELECT MAX(created_at) FROM FS_REQUEST_STATUS_LOG WHERE request_id = r.request_id AND status = '" . RequestStatus::APPROVED_SUPERVISOR->value . "') as approved_supervisor_at"),
            DB::raw("(SELECT MAX(created_at) FROM FS_REQUEST_STATUS_LOG WHERE request_id = r.request_id AND status = '" . RequestStatus::ACCEPTED_INVENTORY->value . "') as accepted_inventory_at"),
            'r.reject_reason',
            'sp.supervisor_name',
            'sub.subinventory_code',
            'r.is_latest',
            'user.username',
        ];
    }

    protected function getOrderColumn(): string
    {
        return 'request_num';
    }

    protected function getQuery(): Builder
    {
        $query = DB::table('FS_REQUEST_LINES as l')
            ->join('FS_REQUESTS as r', 'r.request_id', '=', 'l.request_id')
            ->leftJoin('FS_I_LKP_PRODUCTS as product', function ($join) {
                $join->on('product.product_id', '=', 'l.product_id')
                    ->on('product.warehouse_id', '=', 'r.warehouse_id');
            })
            ->leftJoin('FS_I_LKP_SALESREPS as salesperson', 'salesperson.salesrep_id', '=', 'r.salesrep_id')
            ->leftJoin('FS_I_LKP_WAREHOUSES as warehouse', 'warehouse.warehouse_id', '=', 'r.warehouse_id')
            ->leftJoin('FS_I_LKP_VANS as van', 'van.van_id', '=', 'l.van_id')
            ->leftJoin('t_users as creator', 'creator.user_id', '=', 'l.created_by')
            ->leftJoin('FS_LOOKUPS as reason_lookup', 'reason_lookup.lookup_id', '=', 'l.reason')
            ->leftjoin('fs_i_lkp_supervisors as sp', 'sp.supervisor_id', '=', 'r.supervisor_id')
            ->leftjoin('fs_i_lkp_subinventories as sub', 'sub.subinventory_id', '=', 'r.subinventory_id')
            ->leftjoin('t_users as user', 'user.user_id', '=', 'r.created_by')
            ->select($this->getSelectColumns());

        switch ($this->reportType) {
            case 'load-request-lines':
                $query->where('r.direction', RequestDirection::LOAD->value)
                    ->where('r.request_type', RequestType::REGULAR->value);
                break;
            case 'unload-request-lines':
                $query->where('r.direction', RequestDirection::UNLOAD->value)
                    ->whereIn('r.request_type', [RequestType::REGULAR->value, RequestType::RETURNS->value]);
                break;
            case 'direct-load-request-lines':
                $query->where('r.direction', RequestDirection::LOAD->value)
                    ->where('r.request_type', RequestType::DIRECT_LOAD->value);
                break;
            case 'full-direct-unload-request-lines':
                $query->where('r.direction', RequestDirection::UNLOAD->value)
                    ->whereIn('r.request_type', [RequestType::DIRECT_UNLOAD->value, RequestType::DIRECT_RETURNS->value]);
                break;
        }

        return $query;
    }

    public function getReportCount(): JsonResponse
    {
        $query = $this->applyFilters($this->getFilters(), $this->getQuery());

        $rowCount = DB::table(DB::raw("({$query->toSql()}) sub"))
            ->mergeBindings($query)
            ->count();

        return response()->json([
            'count_rows' => $rowCount,
            'success' => true,
        ], 200);
    }

    protected function getFilters(): array
    {
        return [
            'search_request_num' => function ($query, $value) {
                return $query->where('r.request_num', 'like', "%$value%");
            },
            'search_salesrep_id' => function ($query, $value) {
                return $query->where('r.salesrep_id', $value);
            },
            'search_creation_from' => function ($query, $value) {
                return $query->whereDate('r.request_date', '>=', $value);
            },
            'search_creation_to' => function ($query, $value) {
                return $query->whereDate('r.request_date', '<=', $value);
            },
            'search_version_status' => function ($query, $value) {
                if ($value === 'active') {
                    $query->whereRaw('l.version_num = (
                        SELECT MAX(l2.version_num)
                        FROM FS_REQUEST_LINES l2
                        JOIN FS_REQUESTS r2 ON r2.request_id = l2.request_id
                        WHERE r2.request_num = r.request_num
                    )');
                } elseif ($value === 'not_active') {
                    $query->whereRaw('l.version_num < (
                        SELECT MAX(l2.version_num)
                        FROM FS_REQUEST_LINES l2
                        JOIN FS_REQUESTS r2 ON r2.request_id = l2.request_id
                        WHERE r2.request_num = r.request_num
                    )');
                }
                return $query;
            },
        ];
    }

    protected function transformData($records)
    {
        $offset = (int) request()->route('offset', 0);
        $index = $offset + 1;

        return $records->map(function ($record) use (&$index) {
            $statusEnum = RequestStatus::tryFrom($record->status);
            return [
                'index' => $index++,
                'request_num' => $record->request_num,
                'version_num' => $record->version_num,
                'supervisor_name' => $record->supervisor_name,
                'subinventory_code' => $record->subinventory_code,
                'salesperson_name' => $record->salesperson_name,
                'username' => $record->username,
                'request_date' => $this->formatDate($record->request_date),
                'warehouse_name' => $record->warehouse_name,
                'approved_supervisor_at' => $record->approved_supervisor_at ? Carbon::parse($record->approved_supervisor_at)->format('Y-m-d H:i:s') : '',
                'accepted_inventory_at' => $record->accepted_inventory_at ? Carbon::parse($record->accepted_inventory_at)->format('Y-m-d H:i:s') : '',
                'van_code' => $record->van_code,
                'status' => $statusEnum ? $statusEnum->mapped() : $record->status,
                'reject_reason' => $record->reject_reason ?? '--',
                'is_latest' => $record->is_latest,
                // Product Data
                'product_code' => $record->product_code,
                'product_name' => $record->product_name,
                'cartons' => number_format((float)$record->cartons, 2),
                'pieces' => number_format((float)$record->pieces, 2),
                'reason' => $record->reason,
                'created_by' => trim(($record->creator_first_name ?? '') . ' ' . ($record->creator_last_name ?? '')),
                'created_at' => $record->created_at ? Carbon::parse($record->created_at)->format('Y-m-d H:i:s') : '',
            ];
        })->toArray();
    }
}
