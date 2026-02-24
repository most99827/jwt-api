<?php

namespace App\DataTables\Visits;

use Illuminate\Http\Request;
use App\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class CollectionVisitDataTable extends DataTables
{
    protected array $selectedColumns = [
        'fs_sales_visits.visit_id',
        'fs_collections.receipt_id',
        'fs_collections.receipt_num',
        'fs_collections.receipt_date',
        'fs_collections.currency_code',
        'fs_collections.amount',
        'fs_collections.created_at as collection_created_at',
        'fs_collections.updated_at as collection_updated_at',
        'creator_salesrep.salesrep_name as collection_created_by',
        'updater_salesrep.salesrep_name as collection_updated_by',

        'fs_collect_invoices.invoice_id',

        'fs_transactions.trx_number',
        'fs_transactions.trx_date',
        'fs_transactions.trx_class',
        'fs_transactions.currency_code as trx_currency',
        'fs_transactions.total_amount',
        'fs_transactions.due_date',
        'fs_transactions.remain_amount',

        'fs_collection_payment.paid_amount',
        'fs_collection_payment.charge',
        'fs_collection_payment.reference_no',
        't_lkp_payment_methods.payment_method_name',

    ];

    protected array $orderColumns = [
        'fs_sales_visits.visit_id',
        'fs_collections.receipt_id',
        'fs_collections.receipt_num',
        'fs_collections.receipt_date',
        'fs_collections.currency_code',
        'fs_collections.amount',
    ];

    protected array $searchColumns = [
        'fs_sales_visits.visit_id',
        'fs_collections.receipt_id',
        'fs_collections.receipt_num',
    ];

    protected array $integerColumns = [
        'fs_sales_visits.visit_id',
        'fs_collections.receipt_id',
    ];


    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    protected function baseQuery()
    {
        return DB::table('fs_sales_visits')

            ->join('fs_visit_activities', 'fs_sales_visits.visit_id', '=', 'fs_visit_activities.visit_id')
            ->join('fs_collections', function ($join) {
                $join->on('fs_visit_activities.module_id', '=', 'fs_collections.receipt_id')
                    ->where('fs_visit_activities.module_code', '=', 'COLLECTION');
            })
            ->join('fs_collect_invoices', 'fs_collections.receipt_id', '=', 'fs_collect_invoices.receipt_id')
            ->join('fs_transactions', function ($join) {
                $join->on('fs_collect_invoices.invoice_id', '=', 'fs_transactions.transaction_id')
                    ->where('fs_transactions.trx_class', '=', 'INV');
            })
            ->join('fs_collection_payment','fs_collect_invoices.receipt_id','=','fs_collection_payment.collection_id')
            ->join('t_lkp_payment_methods', 'fs_collection_payment.payment_method_id', '=', 't_lkp_payment_methods.payment_method_id')
            ->join('fs_i_lkp_salesreps', 'fs_collections.salesrep_id', '=', 'fs_i_lkp_salesreps.salesrep_id')
            ->join('fs_i_lkp_customers', 'fs_collections.customer_id', '=', 'fs_i_lkp_customers.customer_id')
            ->leftJoin('fs_i_lkp_customer_sites', 'fs_collections.site_id', '=', 'fs_i_lkp_customer_sites.site_id')

            ->leftJoin('t_users as creator', 'fs_sales_visits.created_by', '=', 'creator.user_id')
            ->leftJoin('t_users as updater', 'fs_sales_visits.updated_by', '=', 'updater.user_id')

            ->leftJoin('fs_i_lkp_salesreps as creator_salesrep', 'creator.salesrep_id', '=', 'creator_salesrep.salesrep_id')
            ->leftJoin('fs_i_lkp_salesreps as updater_salesrep', 'updater.salesrep_id', '=', 'updater_salesrep.salesrep_id');
    }

    protected function getTotalRecords()
    {
        $query = $this->baseQuery()
            ->selectRaw('COUNT(DISTINCT fs_collections.receipt_id) as rows_count');

        $this->handleSearchQuery($query);

        return $query->first()->rows_count ?? 0;
    }

    protected function handleSearchQuery($query)
    {
        if ($this->request->filled('visitId')) {
            $query->where('fs_sales_visits.visit_id', $this->request->visitId);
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
                $this->getOrderColumnName() ?? 'fs_sales_visits.visit_id',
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
                'visit_id' => $record->visit_id,
                'receipt_id' => $record->receipt_id,
                'receipt_num' => $record->receipt_num,
                'receipt_date' => $record->receipt_date,
                'currency_code' => $record->currency_code,
                'amount' => $record->amount,
                'collection_created_by' => $record->collection_created_by,
                'collection_created_at' => $record->collection_created_at,
                'collection_updated_by' => $record->collection_updated_by,
                'collection_updated_at' => $record->collection_updated_at,
                'invoice_id' => $record->invoice_id,
                'trx_number' => $record->trx_number,
                'trx_date' => $record->trx_date,
                'trx_class' => $record->trx_class,
                'total_amount' => $record->total_amount,
                'due_date' => $record->due_date,
                'remain_amount' => $record->remain_amount,
                'paid_amount' => $record->paid_amount,
                'charge' => $record->charge,
                'reference_no' => $record->reference_no,
                'payment_method_name' => $record->payment_method_name,
            ];
        }
        return $data;
    }
}
