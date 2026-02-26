<?php

namespace App\DataTables\Visits;

use Illuminate\Http\Request;
use App\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class VisitMainDataTable extends DataTables
{
    protected array $selectedColumns = [
        'fs_sales_visits.visit_id',
        'fs_sales_routes.route_name',
        'fs_i_lkp_salesreps.salesrep_name',
        'fs_i_lkp_customers.customer_name',
        'fs_i_lkp_customer_sites.site_name',
        'fs_i_lkp_customer_sites.address as site_address',
        'fs_i_lkp_customer_sites.city as site_city',
        'fs_sales_visits.begin_date',
        'fs_sales_visits.end_date',
        'fs_sales_visits.is_planned',
        'fs_sales_visits.status as visit_status',
        'fs_sales_visits.notes as visit_notes',
        'fs_sales_visits.created_at as visit_created_at',
        'fs_sales_visits.updated_at as visit_updated_at',
        'creator_salesrep.salesrep_name as visit_created_by',
        'updater_salesrep.salesrep_name as visit_updated_by',
    ];

    protected array $orderColumns = [
        'fs_sales_routes.route_name',
        'fs_i_lkp_customers.customer_name',
        'fs_i_lkp_customer_sites.site_name',
        'fs_i_lkp_customer_sites.address',
        'fs_i_lkp_customer_sites.city',
        'fs_sales_visits.visit_id',
        'fs_sales_visits.status',
        'fs_sales_visits.notes',
        'fs_sales_visits.is_planned',
        'fs_sales_visits.created_at',

    ];

    protected array $searchColumns = [
        'fs_sales_routes.route_name',
        'fs_i_lkp_customers.customer_name',
        'fs_i_lkp_customer_sites.site_name',
        'fs_i_lkp_customer_sites.address',
        'fs_i_lkp_customer_sites.city',
        'fs_sales_visits.visit_id',
        'fs_sales_visits.status',
        'fs_sales_visits.notes',
        'fs_sales_visits.is_planned',
        'fs_sales_visits.created_at',
    ];

    protected array $integerColumns = [
        'fs_sales_visits.visit_id',
    ];


    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    protected function baseQuery()
    {
        return DB::table('fs_sales_visits')
            ->where('fs_sales_visits.salesrep_id', auth()->user()->salesrep_id)

        ->join('fs_i_lkp_salesreps', 'fs_sales_visits.salesrep_id', '=', 'fs_i_lkp_salesreps.salesrep_id')

            ->leftJoin('fs_van_salesreps', function ($join) {
                $join->on('fs_van_salesreps.salesrep_id', '=', 'fs_sales_visits.salesrep_id')
                    ->where('fs_van_salesreps.is_active', 'Y');
            })

            // ->leftJoin('fs_i_lkp_vans','fs_i_lkp_vans.van_id','=','fs_van_salesreps.van_id')

            ->leftJoin('fs_sales_routes', function ($join) {
                $join->on('fs_sales_visits.route_id', '=', 'fs_sales_routes.route_id')
                    ->on('fs_sales_routes.salesrep_id', '=', 'fs_i_lkp_salesreps.salesrep_id');
            })

            ->join('fs_i_lkp_customers', 'fs_sales_visits.customer_id', '=', 'fs_i_lkp_customers.customer_id')
            ->leftJoin('fs_i_lkp_customer_sites', 'fs_sales_visits.site_id', '=', 'fs_i_lkp_customer_sites.site_id')

            ->leftJoin('t_users as creator', 'fs_sales_visits.created_by', '=', 'creator.user_id')
            ->leftJoin('t_users as updater', 'fs_sales_visits.updated_by', '=', 'updater.user_id')

            ->leftJoin('fs_i_lkp_salesreps as creator_salesrep', 'creator.salesrep_id', '=', 'creator_salesrep.salesrep_id')
            ->leftJoin('fs_i_lkp_salesreps as updater_salesrep', 'updater.salesrep_id', '=', 'updater_salesrep.salesrep_id');
    }

    protected function getTotalRecords()
    {
        $query = $this->baseQuery()
                ->selectRaw('COUNT(*) as rows_count');


        $this->handleSearchQuery($query);

        return $query->first()->rows_count ?? 0;
    }

    protected function handleSearchQuery($query)
    {
        if (!empty(trim($this->getSearchText()))) {
            $searchText = strtoupper($this->getSearchText());
            $query->where(function ($q) use ($searchText) {
                foreach ($this->searchColumns as $column) {
                    $q->orWhere(DB::raw("UPPER($column)"), 'LIKE', "%{$searchText}%");
                }
            });
        }
        if ($this->request->filled('search_visit_customers')) {
            $query->where('fs_sales_visits.customer_id', $this->request->search_visit_customers);
        }
        if ($this->request->filled('search_visit_customers_sites')) {
            $query->where('fs_sales_visits.site_id', $this->request->search_visit_customers_sites);
        }
        if ($this->request->filled('search_visit_begin_date') && $this->request->filled('search_visit_end_date')) {
            $query->whereBetween('fs_sales_visits.begin_date', [
                $this->request->search_visit_begin_date . ' 00:00:00',
                $this->request->search_visit_end_date . ' 23:59:59'
            ]);
        } elseif ($this->request->filled('search_visit_begin_date')) {
            $query->whereDate('fs_sales_visits.begin_date', '>=', $this->request->search_visit_begin_date);
        } elseif ($this->request->filled('search_visit_end_date')) {
            $query->whereDate('fs_sales_visits.begin_date', '<=', $this->request->search_visit_end_date);
        }

        return $query;
    }

    protected function getRecordsData()
    {
        $query = $this->baseQuery()
            ->select(array_merge($this->selectedColumns, [
                DB::raw('ROUND((fs_sales_visits.end_date - fs_sales_visits.begin_date) * 24 * 60) as duration_minutes')
            ]))
            ->orderBy('fs_sales_visits.created_at', 'DESC')
//            ->orderBy(
//                $this->getOrderColumnName() ?? 'fs_sales_visits.created_at',
//                $this->getOrderType() ?? 'desc'
//            )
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
            $durationText = "-";

            if (!empty($record->begin_date) && !empty($record->end_date)) {
                $totalMinutes = $record->duration_minutes ?? 0;
                $hours = floor($totalMinutes / 60);
                $minutes = $totalMinutes % 60;
                $durationText = ($hours > 0 ? $hours . "h " : "") . " : " . $minutes . "m";
                // $durationText = sprintf('%02d:%02d', $hours, $minutes);
            }
            $data[] = [
                'visit_id' => $record->visit_id,
                'salesRep' => $record->salesrep_name,
                'route_name' => $record->route_name,
                'customer' => $record->customer_name,
                'site_name' => $record->site_name,
                'site_address' => $record->site_address,
                'site_city' => $record->site_city,
                'start_date' => $record->begin_date,
                'end_date' => $record->end_date,
                'duration'   => $durationText,
                'status' => $record->visit_status,
                'notes' => $record->visit_notes,
                'planned' => $record->is_planned,
                'created_at' => $record->visit_created_at,
                'created_by' => $record->visit_created_by,
                'updated_at' => $record->visit_updated_at,
                'updated_by' => $record->visit_updated_by
            ];
        }
        return $data;
    }
}
