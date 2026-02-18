<?php

namespace App\Services\Reports\Visits;

use App\Enums\OrderCategory;
use App\Services\Reports\ReportDataTableSharedLogic;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class VisitsReportService extends ReportDataTableSharedLogic
{
    private string $reportType;

    public function __construct(string $reportType = 'visits-report')
    {
        $this->reportType = $reportType;
    }

    protected function getSelectColumns(): array
    {
        $columns = $this->getBaseColumns();

        if ($this->hasOrderData()) {
            $columns = array_merge($columns, $this->getOrderColumns());
        }

        if ($this->hasProductData()) {
            $columns = array_merge($columns, $this->getProductColumns());
        }

        return $columns;
    }

    protected function getOrderColumn(): string
    {
        return 'v.begin_date';
    }

    protected function getQuery(): Builder
    {
        $query = $this->buildBaseQuery();

        if ($this->hasOrderData()) {
            $this->addOrderJoins($query);
            $this->addModuleCodeFilter($query);
        }

        return $query->select($this->getSelectColumns());
    }

    protected function getFilters(): array
    {
        return [
            'search_salesrep_id' => fn($query, $value) => $query->where('v.salesrep_id', $value),
            'search_customer_id' => fn($query, $value) => $query->where('v.customer_id', $value),
            'search_site_id' => fn($query, $value) => $query->where('v.site_id', $value),
            'search_van_id' => fn($query, $value) => $query->where('van.van_id', $value),
            'search_date_from' => fn($query, $value) => $query->whereDate('v.begin_date', '>=', $value),
            'search_date_to' => fn($query, $value) => $query->whereDate('v.begin_date', '<=', $value),
        ];
    }

    protected function transformData($records)
    {
        $offset = (int) request()->route('offset', 0);
        $index = $offset + 1;

        return $records->map(function ($record) use (&$index) {
            $data = $this->getBaseData($record, $index++);
            $data['duration'] = calculateDuration($record->begin_date, $record->end_date);

            if ($this->hasOrderData()) {
                $data = array_merge($data, $this->getOrderData($record));
            }

            if ($this->hasProductData()) {
                $data = array_merge($data, $this->getProductData($record));
            }

            $data = array_merge($data, $this->getVisitDetailsData($record));

            return $data;
        })->toArray();
    }


    private function hasOrderData(): bool
    {
        return $this->reportType !== 'visits-report';
    }

    private function hasProductData(): bool
    {
        return in_array($this->reportType, ['visits-order-products', 'visits-return-products']);
    }

    private function isOrderReport(): bool
    {
        return in_array($this->reportType, ['visits-order', 'visits-order-products']);
    }

    private function isReturnReport(): bool
    {
        return in_array($this->reportType, ['visits-return', 'visits-return-products']);
    }


    private function getBaseColumns(): array
    {
        return [
            'salesperson.salesrep_name',
            'customer.customer_name',
            'site.site_name',
            'route.route_name',
            'van.van_code',
            'v.begin_date',
            'v.end_date',
            'v.status',
            'v.notes',
            'v.created_at',
            'user.username as created_by_user',
            'v.updated_at',
            'updater.username as updated_by_user'
        ];
    }

    private function getOrderColumns(): array
    {
        return [
            'act_lkp.description as activity_name',
            'orders.order_number',
            'orders.order_date',
            'orders.created_at as order_created_at',
            'orders.total_amount',
            'activity.module_code'
        ];
    }

    private function getProductColumns(): array
    {
        $columns = [
            'warehouse.warehouse_name',
            'product.product_name',
            'uom.uom_name',
            'order_lines.ordered_quantity',
            'order_lines.shipped_quantity',
            'order_lines.unit_price',
            'order_lines.sales_price',
            'order_lines.line_amount',
        ];

        if ($this->isReturnReport()) {
            $columns[] = 'order_lines.return_reason';
        }

        $columns = array_merge($columns, [
            'order_lines.status as line_status',
            'order_lines.created_at as line_created_at',
            'line_creator.username as line_created_by',
            'order_lines.updated_at as line_updated_at',
            'line_updater.username as line_updated_by'
        ]);

        return $columns;
    }


    private function buildBaseQuery(): Builder
    {
        return DB::table('FS_SALES_VISITS as v')
            ->leftJoin('FS_I_LKP_SALESREPS as salesperson', 'salesperson.salesrep_id', '=', 'v.salesrep_id')
            ->leftJoin('FS_I_LKP_CUSTOMERS as customer', 'customer.customer_id', '=', 'v.customer_id')
            ->leftJoin('FS_I_LKP_CUSTOMER_SITES as site', 'site.site_id', '=', 'v.site_id')
            ->leftJoin('FS_SALES_ROUTES as route', 'route.route_id', '=', 'v.route_id')
            ->leftJoin('FS_VAN_SALESREPS as van_sales', 'van_sales.salesrep_id', '=', 'v.salesrep_id')
            ->leftJoin('FS_I_LKP_VANS as van', 'van.van_id', '=', 'van_sales.van_id')
            ->leftJoin('T_USERS as user', 'user.user_id', '=', 'v.created_by')
            ->leftJoin('T_USERS as updater', 'updater.user_id', '=', 'v.updated_by')
            ->where('van_sales.is_active', 'Y');
    }

    private function addOrderJoins(Builder $query): void
    {
        $query->join('FS_VISIT_ACTIVITIES as activity', 'activity.visit_id', '=', 'v.visit_id')
            ->leftJoin('FS_SALES_ORDERS as orders', 'orders.order_id', '=', 'activity.module_id')
            ->leftJoin('FS_LKP_SALES_ACTIVITIES as act_lkp', 'act_lkp.activity_id', '=', 'activity.activity_id');

        if ($this->hasProductData()) {
            $this->addProductJoins($query);
        }
    }

    private function addProductJoins(Builder $query): void
    {
        $query->join('FS_SALES_ORDER_LINES as order_lines', 'order_lines.order_id', '=', 'orders.order_id')
            ->leftJoin('FS_I_LKP_WAREHOUSES as warehouse', 'warehouse.warehouse_id', '=', 'order_lines.warehouse_id')
            ->leftJoin('FS_I_LKP_PRODUCTS as product', function ($join) {
                $join->on('product.product_id', '=', 'order_lines.product_id')
                    ->on('product.warehouse_id', '=', 'order_lines.warehouse_id');
            })
            ->leftJoin('FS_I_LKP_UOMS as uom', 'uom.uom_id', '=', 'order_lines.uom_id')
            ->leftJoin('T_USERS as line_creator', 'line_creator.user_id', '=', 'order_lines.created_by')
            ->leftJoin('T_USERS as line_updater', 'line_updater.user_id', '=', 'order_lines.updated_by');
    }

    private function addModuleCodeFilter(Builder $query): void
    {
        if ($this->isOrderReport()) {
            $query->where('activity.module_code', OrderCategory::ORDER->value);
        } elseif ($this->isReturnReport()) {
            $query->where('activity.module_code', OrderCategory::RETURN->value);
        }
    }


    private function getBaseData($record, int $index): array
    {
        return [
            'index' => $index,
            'salesrep_name' => $record->salesrep_name,
            'customer_name' => $record->customer_name,
            'site_name' => $record->site_name,
            'route_name' => $record->route_name,
            'van_code' => $record->van_code,
        ];
    }

    private function getOrderData($record): array
    {
        return [
            'activity_name' => $record->activity_name,
            'order_number' => $record->order_number,
            'order_date' => $record->order_date ? Carbon::parse($record->order_date)->format('Y-m-d') : '',
            'order_created_at' => $record->order_created_at ? Carbon::parse($record->order_created_at)->format('Y-m-d H:i:s') : '',
            'total_amount' => number_format($record->total_amount, 2),
        ];
    }

    private function getProductData($record): array
    {
        $data = [
            'warehouse_name' => $record->warehouse_name,
            'product_name' => $record->product_name,
            'uom_name' => $record->uom_name,
            'ordered_quantity' => number_format($record->ordered_quantity, 2),
            'shipped_quantity' => number_format($record->shipped_quantity, 2),
            'unit_price' => number_format($record->unit_price, 2),
            'sales_price' => number_format($record->sales_price, 2),
            'line_amount' => number_format($record->line_amount, 2),
        ];

        if ($this->isReturnReport()) {
            $data['return_reason'] = $record->return_reason;
        }

        $data = array_merge($data, [
            'line_status' => $record->line_status,
            'line_created_at' => $record->line_created_at ? Carbon::parse($record->line_created_at)->format('Y-m-d H:i:s') : '',
            'line_created_by' => $record->line_created_by,
            'line_updated_at' => $record->line_updated_at ? Carbon::parse($record->line_updated_at)->format('Y-m-d H:i:s') : '',
            'line_updated_by' => $record->line_updated_by,
        ]);

        return $data;
    }

    private function getVisitDetailsData($record): array
    {
        return [
            'begin_date' => $record->begin_date ? Carbon::parse($record->begin_date)->format('Y-m-d H:i:s') : '',
            'end_date' => $record->end_date ? Carbon::parse($record->end_date)->format('Y-m-d H:i:s') : '',
            'status' => $record->status,
            'notes' => $record->notes,
            'created_at' => $record->created_at ? Carbon::parse($record->created_at)->format('Y-m-d H:i:s') : '',
            'created_by_user' => $record->created_by_user,
            'updated_at' => $record->updated_at ? Carbon::parse($record->updated_at)->format('Y-m-d H:i:s') : '',
            'updated_by_user' => $record->updated_by_user,
        ];
    }
}
