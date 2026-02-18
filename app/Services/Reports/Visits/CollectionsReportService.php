<?php

namespace App\Services\Reports\Visits;

use App\Enums\OrderCategory;
use App\Services\Reports\ReportDataTableSharedLogic;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CollectionsReportService extends ReportDataTableSharedLogic
{
    private string $reportType;

    public function __construct(string $reportType = 'visits-collection')
    {
        $this->reportType = $reportType;
    }

    protected function getSelectColumns(): array
    {
        $columns = array_merge(
            $this->getBaseColumns(),
            $this->getCollectionColumns()
        );

        if ($this->hasInvoiceData()) {
            $columns = array_merge($columns, $this->getInvoiceColumns(), $this->getTransactionColumns());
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
        $this->addCollectionJoins($query);

        if ($this->hasInvoiceData()) {
            $this->addInvoiceJoins($query);
        }
//        Log::info('auth user:', ['user' => auth('api')->user()]);
        $salesrepId = auth('api')->user()?->salesrep_id;
        if ($salesrepId) {
            $query->where('v.salesrep_id', $salesrepId);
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
            $data = array_merge($data, $this->getCollectionData($record));

            if ($this->hasInvoiceData()) {
                $data = array_merge($data, $this->getInvoiceData($record));
                $data = array_merge($data, $this->getTransactionData($record));
            }

            $data = array_merge($data, $this->getVisitDetailsData($record));

            return $data;
        })->toArray();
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

    private function getCollectionColumns(): array
    {
        return [
            'act_lkp.description as activity_name',
            'collections.receipt_num',
            'collections.receipt_date',
            'collections.currency_code',
            'collections.amount as collection_amount',
            'collections.created_at as collection_created_at',
            'collection_creator.username as collection_created_by',
            'collections.updated_at as collection_updated_at',
            'collection_updater.username as collection_updated_by',
            'activity.module_code'
        ];
    }

    private function hasInvoiceData(): bool
    {
        return $this->reportType === 'visits-collection-invoices';
    }

    private function getInvoiceColumns(): array
    {
        return [
            'collect_invoices.currency_code as invoice_currency_code',
            'collect_invoices.amount as invoice_amount',
            'collect_invoices.created_at as invoice_created_at',
            'invoice_creator.username as invoice_created_by',
            'collect_invoices.updated_at as invoice_updated_at',
            'invoice_updater.username as invoice_updated_by'
        ];
    }

    private function getTransactionColumns(): array
    {
        return [
            'transactions.trx_number',
            'transactions.trx_date',
            'transactions.trx_class',
            'orders.order_number as order_number',
            'transactions.order_date',
            'transactions.currency_code as trx_currency_code',
            'transactions.total_amount as trx_total_amount',
            'transactions.due_date',
            'transactions.remain_amount',
            'transactions.created_at as trx_created_at',
            'trx_creator.username as trx_created_by',
            'transactions.updated_at as trx_updated_at',
            'trx_updater.username as trx_updated_by'
        ];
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

    private function addCollectionJoins(Builder $query): void
    {
        $query->join('FS_VISIT_ACTIVITIES as activity', 'activity.visit_id', '=', 'v.visit_id')
            ->leftJoin('FS_COLLECTIONS as collections', 'collections.receipt_id', '=', 'activity.module_id')
            ->leftJoin('FS_LKP_SALES_ACTIVITIES as act_lkp', 'act_lkp.activity_id', '=', 'activity.activity_id')
            ->leftJoin('T_USERS as collection_creator', 'collection_creator.user_id', '=', 'collections.created_by')
            ->leftJoin('T_USERS as collection_updater', 'collection_updater.user_id', '=', 'collections.updated_by')
            ->where('activity.module_code', OrderCategory::COLLECTION);
    }

    private function addInvoiceJoins(Builder $query): void
    {
        $query->leftJoin('FS_COLLECT_INVOICES as collect_invoices', 'collect_invoices.receipt_id', '=', 'collections.receipt_id')
            ->leftJoin('T_USERS as invoice_creator', 'invoice_creator.user_id', '=', 'collect_invoices.created_by')
            ->leftJoin('T_USERS as invoice_updater', 'invoice_updater.user_id', '=', 'collect_invoices.updated_by')
            ->leftJoin('FS_TRANSACTIONS as transactions', 'transactions.transaction_id', '=', 'collect_invoices.invoice_id')
            ->leftJoin('FS_SALES_ORDERS as orders', 'orders.order_id', '=', 'transactions.order_id')
            ->leftJoin('T_USERS as trx_creator', 'trx_creator.user_id', '=', 'transactions.created_by')
            ->leftJoin('T_USERS as trx_updater', 'trx_updater.user_id', '=', 'transactions.updated_by');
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

    private function getCollectionData($record): array
    {
        return [
            'activity_name' => $record->activity_name,
            'receipt_num' => $record->receipt_num,
            'receipt_date' => $record->receipt_date ? Carbon::parse($record->receipt_date)->format('Y-m-d') : '',
            'collection_currency_code' => $record->currency_code,
            'collection_amount' => number_format($record->collection_amount, 2),
            'collection_created_at' => $record->collection_created_at ? Carbon::parse($record->collection_created_at)->format('Y-m-d H:i:s') : '',
            'collection_created_by' => $record->collection_created_by,
            'collection_updated_at' => $record->collection_updated_at ? Carbon::parse($record->collection_updated_at)->format('Y-m-d H:i:s') : '',
            'collection_updated_by' => $record->collection_updated_by,
        ];
    }

    private function getInvoiceData($record): array
    {
        return [
            'invoice_currency_code' => $record->invoice_currency_code,
            'invoice_amount' => $record->invoice_amount ? number_format($record->invoice_amount, 2) : '',
            'invoice_created_at' => $record->invoice_created_at ? Carbon::parse($record->invoice_created_at)->format('Y-m-d H:i:s') : '',
            'invoice_created_by' => $record->invoice_created_by,
            'invoice_updated_at' => $record->invoice_updated_at ? Carbon::parse($record->invoice_updated_at)->format('Y-m-d H:i:s') : '',
            'invoice_updated_by' => $record->invoice_updated_by,
        ];
    }

    private function getTransactionData($record): array
    {
        return [
            'trx_number' => $record->trx_number,
            'trx_date' => $record->trx_date ? Carbon::parse($record->trx_date)->format('Y-m-d') : '',
            'trx_class' => $record->trx_class,
            'order_number' => $record->order_number,
            'order_date' => $record->order_date ? Carbon::parse($record->order_date)->format('Y-m-d') : '',
            'trx_currency_code' => $record->trx_currency_code,
            'trx_total_amount' => $record->trx_total_amount ? number_format($record->trx_total_amount, 2) : '',
            'due_date' => $record->due_date ? Carbon::parse($record->due_date)->format('Y-m-d') : '',
            'remain_amount' => $record->remain_amount ? number_format($record->remain_amount, 2) : '',
            'trx_created_at' => $record->trx_created_at ? Carbon::parse($record->trx_created_at)->format('Y-m-d H:i:s') : '',
            'trx_created_by' => $record->trx_created_by,
            'trx_updated_at' => $record->trx_updated_at ? Carbon::parse($record->trx_updated_at)->format('Y-m-d H:i:s') : '',
            'trx_updated_by' => $record->trx_updated_by,
        ];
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
