<?php

namespace App\DataTables\Visits;

use Illuminate\Http\Request;
use App\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class OrderReturnVisitDataDataTable extends DataTables
{
    protected array $selectedColumns = [
        'v.visit_id',
        'o.order_id',
        'pl.list_name',
        'header_salesrep.salesrep_name as salesrep_name',
        'c.customer_name',
        's.site_name',
        's.address as site_address',
        's.city as site_city',
        'o.order_date',
        'o.category',
        'o.status as order_status',
        'o.total_amount',
        'o.order_number',
        'o.created_at as visit_created_at',
        'o.updated_at as visit_updated_at',
        'header_creator_rep.salesrep_name as visit_created_by',
        'header_updater_rep.salesrep_name as visit_updated_by',

        'ol.line_id',
        'p.product_code',
        'p.product_name',
        'uom.uom_code',
        'uom.uom_name',
        'ol.ordered_quantity',
        'ol.shipped_quantity',
        'ol.unit_price',
        'ol.sales_price',
        'ol.status as order_line_status',
        'ol.line_amount',
        'ol.return_reason',

        'ol.created_at as line_visit_created_at',
        'ol.updated_at as line_visit_updated_at',
        'line_creator_rep.salesrep_name as line_visit_created_by',
        'line_updater_rep.salesrep_name as line_visit_updated_by'
    ];

    protected array $orderColumns = [
        'v.visit_id',
        'o.order_id',
        'pl.list_name',
        'header_salesrep.salesrep_name',
        'c.customer_name',
        's.site_name',
        's.address',
        's.city',
        'o.order_date',
        'o.category',
        'o.status',
        'o.total_amount',
        'o.order_number',
        'o.created_at',
        'o.updated_at',
        'header_creator_rep.salesrep_name',
        'header_updater_rep.salesrep_name',

        'ol.line_id',
        'p.product_code',
        'p.product_name',
        'uom.uom_code',
        'uom.uom_name',
        'ol.ordered_quantity',
        'ol.shipped_quantity',
        'ol.unit_price',
        'ol.sales_price',
        'ol.status',
        'ol.line_amount',
        'ol.return_reason',

        'ol.created_at',
        'ol.updated_at',
        'line_creator_rep.salesrep_name',
        'line_updater_rep.salesrep_name'
    ];

    protected array $searchColumns = [
        'v.visit_id',
        'o.order_id',
        'pl.list_name',
        'header_salesrep.salesrep_name',
        'c.customer_name',
        's.site_name',
        's.address',
        's.city',
        'o.order_date',
        'o.category',
        'o.status',
        'o.total_amount',
        'o.order_number',
        'o.created_at',
        'o.updated_at',
        'header_creator_rep.salesrep_name',
        'header_updater_rep.salesrep_name',

        'ol.line_id',
        'p.product_code',
        'p.product_name',
        'uom.uom_code',
        'uom.uom_name',
        'ol.ordered_quantity',
        'ol.shipped_quantity',
        'ol.unit_price',
        'ol.sales_price',
        'ol.status',
        'ol.line_amount',
        'ol.return_reason',

        'ol.created_at',
        'ol.updated_at',
        'line_creator_rep.salesrep_name',
        'line_updater_rep.salesrep_name'

    ];

    protected array $integerColumns = [
        'v.visit_id',
        'o.order_id',
    ];


    public function __construct(Request $request)
    {
        parent::__construct($request);
    }


    protected function baseQuery()
    {
        $moduleCode = $this->request->get('module_type', 'ORDER');

        return DB::table('fs_sales_visits as v')
            ->join('fs_visit_activities as va', 'v.visit_id', '=', 'va.visit_id')
            ->join('fs_sales_orders as o', function ($join) use ($moduleCode) {
                $join->on('va.module_id', '=', 'o.order_id')
                    ->where('va.module_code', '=', $moduleCode);
            })

            ->join('fs_sales_order_lines as ol', 'o.order_id', '=', 'ol.order_id')
            ->join('fs_i_lkp_products as p', function ($join) {
                $join->on('ol.product_id', '=', 'p.product_id')
                    ->on('ol.warehouse_id', '=', 'p.warehouse_id');
            })

            ->join('fs_i_lkp_customers as c', 'o.customer_id', '=', 'c.customer_id')
            ->join('fs_i_lkp_price_lists as pl', 'o.price_list_id', '=', 'pl.price_list_id')
            ->join('fs_i_lkp_salesreps as header_salesrep', 'o.salesrep_id', '=', 'header_salesrep.salesrep_id')

            ->leftJoin('fs_i_lkp_customer_sites as s', 'o.site_id', '=', 's.site_id')
            ->leftJoin('fs_i_lkp_uoms as uom', 'ol.uom_id', '=', 'uom.uom_id')

            ->leftJoin('t_users as header_creator', 'v.created_by', '=', 'header_creator.user_id')
            ->leftJoin('fs_i_lkp_salesreps as header_creator_rep', 'header_creator.salesrep_id', '=', 'header_creator_rep.salesrep_id')
            ->leftJoin('t_users as header_updater', 'v.updated_by', '=', 'header_updater.user_id')
            ->leftJoin('fs_i_lkp_salesreps as header_updater_rep', 'header_updater.salesrep_id', '=', 'header_updater_rep.salesrep_id')

            ->leftJoin('t_users as line_creator', 'ol.created_by', '=', 'line_creator.user_id')
            ->leftJoin('fs_i_lkp_salesreps as line_creator_rep', 'line_creator.salesrep_id', '=', 'line_creator_rep.salesrep_id')
            ->leftJoin('t_users as line_updater', 'ol.updated_by', '=', 'line_updater.user_id')
            ->leftJoin('fs_i_lkp_salesreps as line_updater_rep', 'line_updater.salesrep_id', '=', 'line_updater_rep.salesrep_id');
    }

    protected function getTotalRecords()
    {
        $query = $this->baseQuery()
            ->selectRaw('COUNT(DISTINCT ol.line_id) as rows_count');

        $this->handleSearchQuery($query);

        return $query->first()->rows_count ?? 0;
    }

    protected function handleSearchQuery($query)
    {
        if($this->request->filled('visitId')) {
            $query->where('v.visit_id', $this->request->visitId);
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
                $this->getOrderColumnName() ?? 'v.visit_id',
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
                'visit_id'          => $record->visit_id,
                'order_id'          => $record->order_id,
                'salesRep'          => $record->salesrep_name,
                'customer'          => $record->customer_name,
                'site_name'         => $record->site_name,
                'site_address'      => $record->site_address,
                'site_city'         => $record->site_city,
                'list_name'         => $record->list_name,
                'order_date'        => $record->order_date,
                'category'          => $record->category,
                'order_status'      => $record->order_status,
                'total_amount'      => $record->total_amount,
                'order_number'      => $record->order_number,
                'created_at'        => $record->visit_created_at,
                'line_id'          => $record->line_id,
                'product_name'     => $record->product_name,
                'product_code'     => $record->product_code,
                'uom_name'         => $record->uom_name,
                'ordered_quantity' => $record->ordered_quantity,
                'shipped_quantity' => $record->shipped_quantity,
                'unit_price'       => $record->unit_price,
                'sales_price'       => $record->sales_price,
                'line_amount'      => $record->line_amount,
                'line_status'      => $record->order_line_status,
                'return_reason'    => $record->return_reason,
                'line_created_at'  => $record->line_visit_created_at,
                'line_created_by'  => $record->line_visit_created_by
            ];
        }
        return $data;
    }
}
