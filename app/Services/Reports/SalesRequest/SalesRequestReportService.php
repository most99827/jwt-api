<?php

namespace App\Services\Reports\SalesRequest;

use App\Enums\RequestStatus;
use App\Services\Reports\ReportDataTableSharedLogic;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use App\Enums\RequestDirection;
use Carbon\Carbon;
use App\Enums\RequestType;

class SalesRequestReportService extends ReportDataTableSharedLogic
{
    private string $reportType;

    public function __construct(string $reportType)
    {
        $this->reportType = $reportType;
    }

    protected function getSelectColumns(): array
    {
        return [
            'v.request_num as request_num',
            'salesperson.salesrep_name as salesperson_name',
            'v.request_date as request_date',
            DB::raw('COUNT(lines.line_id) as items'),
            'warehouse.warehouse_name as warehouse_name',
            'v.request_id as request_id',
            DB::raw("(SELECT MAX(created_at) FROM FS_REQUEST_STATUS_LOG WHERE request_id = v.request_id AND status = '" . RequestStatus::APPROVED_SUPERVISOR->value . "') as approved_supervisor_at"),
            DB::raw("(SELECT MAX(created_at) FROM FS_REQUEST_STATUS_LOG WHERE request_id = v.request_id AND status = '" . RequestStatus::ACCEPTED_INVENTORY->value . "') as accepted_inventory_at"),
            'v.version_num',
            'v.status',
            'v.is_latest',
            'sp.supervisor_name',
            'sub.subinventory_code',
            'van.van_code',
            'user.username',
            'v.reject_reason'
        ];
    }

    protected function getOrderColumn(): string
    {
        return 'request_num';
    }

    protected function getQuery(): Builder
    {
        $query = DB::table('FS_REQUESTS as v')
            ->leftJoin('FS_I_LKP_SALESREPS as salesperson', 'salesperson.salesrep_id', '=', 'v.salesrep_id')
            ->leftJoin('FS_I_LKP_WAREHOUSES as warehouse', 'warehouse.warehouse_id', '=', 'v.warehouse_id')
            ->leftJoin('FS_REQUEST_LINES as lines', 'lines.request_id', '=', 'v.request_id')
            ->leftjoin('fs_i_lkp_supervisors as sp', 'sp.supervisor_id', '=', 'v.supervisor_id')
            ->leftjoin('fs_i_lkp_subinventories as sub', 'sub.subinventory_id', '=', 'v.subinventory_id')
            ->leftjoin('fs_i_lkp_vans as van', 'van.van_id', '=', 'v.van_id')
            ->leftjoin('t_users as user', 'user.user_id', '=', 'v.created_by')
            ->select($this->getSelectColumns())
            ->groupBy(
                'v.request_id',
                'v.request_num',
                'v.request_date',
                'v.version_num',
                'warehouse.warehouse_name',
                'sp.supervisor_name',
                'sub.subinventory_code',
                'salesperson.salesrep_name',
                'van.van_code',
                'v.status',
                'v.is_latest',
                'user.username',
                'v.reject_reason'
            );

        switch ($this->reportType) {
            case 'load-request':
                $query->where('v.direction', RequestDirection::LOAD->value)
                    ->where('v.request_type', RequestType::REGULAR->value);
                break;
            case 'unload-request':
                $query->where('v.direction', RequestDirection::UNLOAD->value)
                    ->whereIn('v.request_type', [RequestType::REGULAR->value, RequestType::RETURNS->value]);
                break;
            case 'direct-load-request':
                $query->where('v.direction', RequestDirection::LOAD->value)
                    ->where('v.request_type', RequestType::DIRECT_LOAD->value);
                break;
            case 'full-direct-unload-request':
                $query->where('v.direction', RequestDirection::UNLOAD->value)
                    ->whereIn('v.request_type', [RequestType::DIRECT_UNLOAD->value, RequestType::DIRECT_RETURNS->value]);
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
                return $query->where('v.request_num', 'like', "%$value%");
            },
            'search_salesrep_id' => function ($query, $value) {
                return $query->where('v.salesrep_id', $value);
            },
            'search_creation_from' => function ($query, $value) {
                return $query->whereDate('v.request_date', '>=', $value);
            },
            'search_creation_to' => function ($query, $value) {
                return $query->whereDate('v.request_date', '<=', $value);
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
                'request_date' => $this->formatDate($record->request_date),
                'items' => $record->items,
                'warehouse_name' => $record->warehouse_name,
                'approved_supervisor_at' => $record->approved_supervisor_at ? Carbon::parse($record->approved_supervisor_at)->format('Y-m-d H:i:s') : '',
                'accepted_inventory_at' => $record->accepted_inventory_at ? Carbon::parse($record->accepted_inventory_at)->format('Y-m-d H:i:s') : '',
                'van_code' => $record->van_code,
                'status' => $statusEnum ? $statusEnum->mapped() : $record->status,
                'reject_reason' => $record->reject_reason ?? '--',
                'is_latest' => $record->is_latest,
                'username' => $record->username,
            ];
        })->toArray();
    }
}
