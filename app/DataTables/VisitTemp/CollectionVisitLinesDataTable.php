<?php

namespace App\DataTables\VisitTemp;

use Illuminate\Http\Request;
use App\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class CollectionVisitLinesDataTable extends DataTables
{
    protected array $selectedColumns = [
        'fs_collect_invoices.receipt_id',
        'fs_collect_invoices.invoice_id',

        'fs_transactions.trx_number',
        'fs_transactions.trx_date',
        'fs_transactions.trx_class',

        'fs_i_lkp_salesreps.salesrep_name',

        'fs_i_lkp_customers.customer_name',

        'fs_i_lkp_customer_sites.site_name',
        'fs_i_lkp_customer_sites.address as site_address',
        'fs_i_lkp_customer_sites.city as site_city',

        'fs_sales_orders.order_number',
        'fs_sales_orders.order_date',

        'fs_transactions.currency_code',
        'fs_transactions.total_amount',
        'fs_transactions.due_date',
        'fs_transactions.remain_amount',

        'fs_collect_invoices.created_at as collection_line_visit_created_at',
        'fs_collect_invoices.updated_at as collection_line_visit_updated_at',

        'creator_salesrep.salesrep_name as collection_line_visit_created_by',
        'updater_salesrep.salesrep_name as collection_line_visit_updated_by',

        'fs_collection_payment.paid_amount',
        'fs_collection_payment.charge',
        'fs_collection_payment.reference_no',
        't_lkp_payment_methods.payment_method_name',
    ];

    protected array $orderColumns = [
        'fs_collect_invoices.receipt_id',
        'fs_collect_invoices.invoice_id',

        'fs_transactions.trx_number',
        'fs_transactions.trx_date',
        'fs_transactions.trx_class',

        'fs_i_lkp_salesreps.salesrep_name',

        'fs_i_lkp_customers.customer_name',

        'fs_i_lkp_customer_sites.site_name',
        'fs_i_lkp_customer_sites.address',
        'fs_i_lkp_customer_sites.city',

        'fs_sales_orders.order_number',
        'fs_sales_orders.order_date',

        'fs_transactions.currency_code',
        'fs_transactions.total_amount',
        'fs_transactions.due_date',
        'fs_transactions.remain_amount',
    ];

    protected array $searchColumns = [

        'fs_collect_invoices.receipt_id',
        'fs_collect_invoices.invoice_id',
        'fs_transactions.trx_number',
        'fs_transactions.trx_class',
        'fs_i_lkp_salesreps.salesrep_name',
        'fs_i_lkp_customers.customer_name',
    ];

    protected array $integerColumns = [
        'fs_collect_invoices.receipt_id',
        'fs_collect_invoices.invoice_id',
    ];


    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    protected function baseQuery()
    {
        return DB::table('fs_collect_invoices')

        ->join('fs_transactions', function ($join) {
            $join->on('fs_collect_invoices.invoice_id', '=', 'fs_transactions.transaction_id')
                ->where('fs_transactions.trx_class', '=', 'INV');
        })
        ->join('fs_collection_payment','fs_collect_invoices.receipt_id','=','fs_collection_payment.collection_id')
        ->join('t_lkp_payment_methods', 'fs_collection_payment.payment_method_id', '=', 't_lkp_payment_methods.payment_method_id')
        ->join('fs_sales_orders', 'fs_transactions.order_id', '=', 'fs_sales_orders.order_id')
        ->leftJoin('fs_i_lkp_salesreps', 'fs_transactions.salesrep_id', '=', 'fs_i_lkp_salesreps.salesrep_id')
        ->leftJoin('fs_i_lkp_customers', 'fs_transactions.customer_id', '=', 'fs_i_lkp_customers.customer_id')
        ->leftJoin('fs_i_lkp_customer_sites', 'fs_transactions.site_id', '=', 'fs_i_lkp_customer_sites.site_id')

        ->leftJoin('t_users as creator', 'fs_collect_invoices.created_by', '=', 'creator.user_id')
        ->leftJoin('t_users as updater', 'fs_collect_invoices.updated_by', '=', 'updater.user_id')
        ->leftJoin('fs_i_lkp_salesreps as creator_salesrep', 'creator.salesrep_id', '=', 'creator_salesrep.salesrep_id')
        ->leftJoin('fs_i_lkp_salesreps as updater_salesrep', 'updater.salesrep_id', '=', 'updater_salesrep.salesrep_id');
    }

    protected function getTotalRecords()
    {
        $query = $this->baseQuery()
            ->selectRaw('COUNT(DISTINCT fs_collect_invoices.receipt_id) as rows_count');

        $this->handleSearchQuery($query);

        return $query->first()->rows_count ?? 0;
    }

    protected function handleSearchQuery($query)
    {
        if ($this->request->filled('receiptId')) {
            $query->where('fs_collect_invoices.receipt_id', $this->request->receiptId);
        }

        if (!empty(trim($this->getSearchText()))) {
            $searchText = strtoupper($this->getSearchText());
            $query->where(function ($q) use ($searchText) {
                foreach ($this->searchColumns as $column) {
                    $q->orWhere(DB::raw("UPPER($column)"), 'LIKE', "%{$searchText}%");
                }
            });
        }
        return $query;
    }

    protected function getRecordsData()
    {
        $query = $this->baseQuery()
            ->select($this->selectedColumns)
            ->distinct()
            ->orderBy(
                $this->getOrderColumnName() ?? 'fs_collect_invoices.receipt_id',
                $this->getOrderType() ?? 'desc'
            )
            ->skip($this->getStart())
            ->take($this->getPageLength());

        $this->handleSearchQuery($query);

        return $query->get();
    }

    public function getAllData(): \Illuminate\Http\JsonResponse
    {
        $totalRecords = $this->getTotalRecords();
        $recordsData  = $this->getRecordsData();

        return response()->json([
            'draw' => $this->getDraw(),
            'iTotalRecords' => $totalRecords,
            'iTotalDisplayRecords' => $totalRecords,
            'aaData' => $this->doOperationOnData($recordsData),
        ]);
    }

    private function doOperationOnData($recordsData): array
    {
        $data = [];
        foreach ($recordsData as $record) {
            $data[] = [
                'receipt_id' => $record->receipt_id,
                'invoice_id' => $record->invoice_id,
                'trx_number' => $record->trx_number,
                'trx_date' => $record->trx_date,
                'trx_class' => $record->trx_class,
                'salesrep_name' => $record->salesrep_name,
                'customer_name' => $record->customer_name,
                'site_name' => $record->site_name,
                'site_address' => $record->site_address,
                'site_city' => $record->site_city,
                'order_number' => $record->order_number,
                'order_date' => $record->order_date,
                'currency_code' => $record->currency_code,
                'total_amount' => $record->total_amount,
                'due_date' => $record->due_date,
                'remain_amount' => $record->remain_amount,
                'collection_line_visit_created_by' => $record->collection_line_visit_created_by,
                'collection_line_visit_created_at' => $record->collection_line_visit_created_at,
                'collection_line_visit_updated_by' => $record->collection_line_visit_updated_by,
                'collection_line_visit_updated_at' => $record->collection_line_visit_updated_at,
                'payment_method_name' => $record->payment_method_name,
                'paid_amount' => $record->paid_amount,
                'charge' => $record->charge,
                'reference_no' => $record->reference_no,
            ];
        }
        return $data;
    }
}
