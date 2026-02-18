<?php

namespace App\DataTables\VisitTemp;

use Illuminate\Http\Request;
use App\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class OrderVisitDataTable extends DataTables
{
    protected array $selectedColumns = [
        'fs_sales_visits.visit_id',
        'fs_sales_orders.order_id',
        'fs_i_lkp_price_lists.list_name',
        'fs_i_lkp_salesreps.salesrep_name',
        'fs_i_lkp_customers.customer_name',
        'fs_i_lkp_customer_sites.site_name',
        'fs_i_lkp_customer_sites.address as site_address',
        'fs_i_lkp_customer_sites.city as site_city',
        'fs_sales_orders.order_date',
        'fs_sales_orders.category',
        'fs_sales_orders.status as order_status',
        'fs_sales_orders.total_amount',
        'fs_sales_orders.order_number',
        'fs_sales_orders.created_at as visit_created_at',
        'fs_sales_orders.updated_at as visit_updated_at',
        'creator_salesrep.salesrep_name as visit_created_by',
        'updater_salesrep.salesrep_name as visit_updated_by',
    ];

    protected array $orderColumns = [
        'fs_sales_visits.visit_id',
        'fs_i_lkp_salesreps.salesrep_name',
        'fs_i_lkp_customers.customer_name',
        'fs_i_lkp_customer_sites.site_name',
        'fs_i_lkp_customer_sites.address',
        'fs_i_lkp_customer_sites.city',
        'fs_sales_orders.order_date',
        'fs_sales_orders.category',
        'fs_sales_orders.status',
        'fs_sales_orders.total_amount',
        'fs_sales_orders.order_number',
    ];

    protected array $searchColumns = [
        'fs_sales_visits.visit_id',
        'fs_i_lkp_price_lists.list_name',
        'fs_i_lkp_salesreps.salesrep_name',
        'fs_i_lkp_customers.customer_name',
        'fs_i_lkp_customer_sites.site_name',
        'fs_i_lkp_customer_sites.address',
        'fs_i_lkp_customer_sites.city',
        'fs_sales_orders.order_number',

    ];

    protected array $integerColumns = [
        'fs_sales_visits.visit_id',
        'fs_sales_orders.order_id',
    ];


    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    protected function baseQuery()
    {
        return DB::table('fs_sales_visits')
            ->join('fs_visit_activities', 'fs_sales_visits.visit_id', '=', 'fs_visit_activities.visit_id')
            ->join('fs_sales_orders', function ($join) {
                $join->on('fs_visit_activities.module_id', '=', 'fs_sales_orders.order_id')
                    ->where('fs_visit_activities.module_code', '=', 'ORDER');
            })
            ->join('fs_i_lkp_price_lists', 'fs_sales_orders.price_list_id', '=', 'fs_i_lkp_price_lists.price_list_id')
            ->join('fs_i_lkp_salesreps', 'fs_sales_orders.salesrep_id', '=', 'fs_i_lkp_salesreps.salesrep_id')
            ->join('fs_i_lkp_customers', 'fs_sales_orders.customer_id', '=', 'fs_i_lkp_customers.customer_id')
            ->leftJoin('fs_i_lkp_customer_sites', 'fs_sales_orders.site_id', '=', 'fs_i_lkp_customer_sites.site_id')

            ->leftJoin('t_users as creator', 'fs_sales_visits.created_by', '=', 'creator.user_id')
            ->leftJoin('t_users as updater', 'fs_sales_visits.updated_by', '=', 'updater.user_id')

            ->leftJoin('fs_i_lkp_salesreps as creator_salesrep', 'creator.salesrep_id', '=', 'creator_salesrep.salesrep_id')
            ->leftJoin('fs_i_lkp_salesreps as updater_salesrep', 'updater.salesrep_id', '=', 'updater_salesrep.salesrep_id');
    }

    protected function getTotalRecords()
    {
        $query = $this->baseQuery()
            ->selectRaw('COUNT(DISTINCT fs_sales_orders.order_id) as rows_count');

        $this->handleSearchQuery($query);

        return $query->first()->rows_count ?? 0;
    }

    protected function handleSearchQuery($query)
    {
        if($this->request->filled('visitId')) {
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
                'order_id' => $record->order_id,
                'salesRep' => $record->salesrep_name,
                'customer' => $record->customer_name,
                'site_name' => $record->site_name,
                'site_address' => $record->site_address,
                'site_city' => $record->site_city,
                'list_name' => $record->list_name,
                'order_date' => $record->order_date,
                'category' => $record->category,
                'order_status' => $record->order_status,
                'total_amount' => $record->total_amount,
                'order_number' => $record->order_number,
                'created_at' => $record->visit_created_at,
                'created_by' => $record->visit_created_by,
                'updated_at' => $record->visit_updated_at,
                'updated_by' => $record->visit_updated_by
            ];
        }
        return $data;
    }
}
