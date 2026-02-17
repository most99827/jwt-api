<?php

namespace App\Services\Reports\Vans;

use App\Services\Reports\ReportDataTableSharedLogic;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VansReportService extends ReportDataTableSharedLogic
{
    private const TYPE_VANS_REPORT = 'vans-report';
    private const TYPE_ASSIGNMENT_HISTORY = 'van-assignment-history';
    private const TYPE_STATUS_HISTORY = 'van-status-history';

    private string $reportType;

    public function __construct(string $reportType = self::TYPE_VANS_REPORT)
    {
        $this->reportType = $reportType;
    }

    protected function getSelectColumns(): array
    {
        return $this->getColumns();
    }

    protected function getQuery(): Builder
    {
        return $this->buildBaseQuery()->select($this->getSelectColumns());
    }

    protected function getFilters(): array
    {
        $filters = ['search_van_id' => fn($query, $value) => $query->where('van.van_id', $value)];

        return match ($this->reportType) {
            self::TYPE_ASSIGNMENT_HISTORY => $this->getAssignmentHistoryFilters($filters),
            self::TYPE_STATUS_HISTORY => $this->getStatusHistoryFilters($filters),
            default => $this->getVansReportFilters($filters),
        };
    }

    protected function transformData($records)
    {
        $offset = (int) request()->route('offset', 0);
        $index = $offset + 1;

        return $records->map(fn($record) => $this->getData($record, $index++))->toArray();
    }

    private function getVansReportFilters(array $filters): array
    {
        return array_merge($filters, [
            'search_salesrep_id' => fn($query, $value) => $query->where('van_sales.salesrep_id', $value),
            'search_van_status' => fn($query, $value) => $query->where('van.van_status', $value),
            'search_plate_no' => fn($query, $value) => $query->where('van.plate_no', 'LIKE', "%{$value}%"),
            'search_warehouse_id' => fn($query, $value) => $query->where('warehouse.warehouse_id', $value),
        ]);
    }

    private function getAssignmentHistoryFilters(array $filters): array
    {
        return array_merge($filters, [
            'search_salesrep_id' => fn($query, $value) => $query->where('van_sales.salesrep_id', $value),
            'search_date_from' => fn($query, $value) => $query->whereDate('van_sales.start_date', '>=', $value),
            'search_date_to' => fn($query, $value) => $query->whereDate('van_sales.start_date', '<=', $value),
            'search_status' => fn($query, $value) => $query->where('van_sales.is_active', $value),
        ]);
    }

    private function getStatusHistoryFilters(array $filters): array
    {
        return array_merge($filters, [
            'search_salesrep_id' => fn($query, $value) => $query->where('van_status.salesrep_id', $value),
            'search_date_from' => fn($query, $value) => $query->whereDate('van_status.start_date', '>=', $value),
            'search_date_to' => fn($query, $value) => $query->whereDate('van_status.start_date', '<=', $value),
            'search_status' => fn($query, $value) => $query->where('van_status.current_status', $value),
        ]);
    }

    private function getColumns(): array
    {
        return match ($this->reportType) {
            self::TYPE_VANS_REPORT => [
                'van.van_code',
                'van.van_type',
                'van.description',
                'van.plate_no',
                'van.van_status',
                'warehouse.warehouse_name',
                'salesperson.salesrep_name',
                'van_sales.start_date as assignment_date',
            ],
            self::TYPE_ASSIGNMENT_HISTORY => [
                'van.van_code',
                'salesperson.salesrep_name',
                'van_sales.start_date',
                'van_sales.end_date',
                'van_sales.is_active',
                'changer.email as change_by',
                'van_sales.change_at',
            ],
            self::TYPE_STATUS_HISTORY => [
                'van.van_code',
                'salesperson.salesrep_name',
                'van_status.start_date',
                'van_status.end_date',
                'van_status.old_status',
                'van_status.current_status',
                'van_status.change_reason',
                'changer.email as change_by',
                'van_status.created_at as change_at',
            ],
            default => [],
        };
    }

    private function buildBaseQuery(): Builder
    {
        return match ($this->reportType) {
            self::TYPE_VANS_REPORT => $this->buildVansReportQuery(),
            self::TYPE_ASSIGNMENT_HISTORY => $this->buildAssignmentHistoryQuery(),
            self::TYPE_STATUS_HISTORY => $this->buildStatusHistoryQuery(),
            default => DB::table('FS_I_LKP_VANS as van'),
        };
    }

    private function buildVansReportQuery(): Builder
    {
        return DB::table('FS_I_LKP_VANS as van')
            ->leftJoin('FS_I_LKP_WAREHOUSES as warehouse', 'warehouse.warehouse_id', '=', 'van.warehouse_id')
            ->leftJoin('FS_VAN_SALESREPS as van_sales', function ($join) {
                $join->on('van_sales.van_id', '=', 'van.van_id')
                    ->where('van_sales.is_active', 'Y');
            })
            ->leftJoin('FS_I_LKP_SALESREPS as salesperson', 'salesperson.salesrep_id', '=', 'van_sales.salesrep_id');
    }

    private function buildAssignmentHistoryQuery(): Builder
    {
        return DB::table('FS_VAN_SALESREPS as van_sales')
            ->join('FS_I_LKP_VANS as van', 'van.van_id', '=', 'van_sales.van_id')
            ->leftJoin('FS_I_LKP_SALESREPS as salesperson', 'salesperson.salesrep_id', '=', 'van_sales.salesrep_id')
            ->leftJoin('T_USERS as changer', 'changer.user_id', '=', 'van_sales.change_by');
    }

    private function buildStatusHistoryQuery(): Builder
    {
        return DB::table('fs_van_statuses_log as van_status')
            ->join('FS_I_LKP_VANS as van', 'van.van_id', '=', 'van_status.van_id')
            ->leftJoin('fs_i_lkp_salesreps as salesperson', 'salesperson.salesrep_id', '=', 'van_status.salesrep_id')
            ->leftJoin('t_users as changer', 'changer.user_id', '=', 'van_status.created_by');
    }

    private function getData($record, int $index): array
    {
        return match ($this->reportType) {
            self::TYPE_VANS_REPORT => $this->getVansReportData($record, $index),
            self::TYPE_ASSIGNMENT_HISTORY => $this->getAssignmentHistoryData($record, $index),
            self::TYPE_STATUS_HISTORY => $this->getStatusHistoryData($record, $index),
            default => [],
        };
    }

    private function getVansReportData($record, int $index): array
    {
        return [
            'index' => $index,
            'van_code' => $record->van_code,
            'van_type' => $record->van_type,
            'description' => $record->description,
            'salesrep_name' => $record->salesrep_name,
            'plate_no' => $record->plate_no,
            'van_status' => $record->van_status,
            'warehouse_name' => $record->warehouse_name,
            'assignment_date' => $this->formatDate($record->assignment_date),
        ];
    }

    private function getAssignmentHistoryData($record, int $index): array
    {
        return [
            'index' => $index,
            'van_code' => $record->van_code,
            'salesrep_name' => $record->salesrep_name,
            'start_date' => $this->formatDate($record->start_date),
            'end_date' => $this->formatDate($record->end_date),
            'is_active' => $record->is_active === 'Y' ? 'Yes' : 'No',
            'change_by' => $record->change_by,
            'change_at' => $record->change_at ? Carbon::parse($record->change_at)->format('Y-m-d H:i:s') : '',
        ];
    }

    private function getStatusHistoryData($record, int $index): array
    {
        return [
            'index' => $index,
            'van_code' => $record->van_code,
            'salesrep_name' => $record->salesrep_name,
            'start_date' => $this->formatDate($record->start_date),
            'end_date' => $this->formatDate($record->end_date),
            'old_status' => $record->old_status,
            'current_status' => $record->current_status,
            'change_reason' => $record->change_reason,
            'change_by' => $record->change_by,
            'change_at' => $record->change_at ? Carbon::parse($record->change_at)->format('Y-m-d H:i:s') : '',
        ];
    }
}
