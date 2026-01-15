<?php

namespace App\DataTables\LoadRequests;

use App\DataTables\DataTables;
use App\Models\LoadRequests\LoadRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Constants\LoadRequests\LoadRequestsConstants;

class ViewRequestsDataTable extends DataTables
{

    protected array $selectedColumns = [
        'fs_requests.request_id',
        'fs_requests.request_num',
        'fs_requests.request_date',
        'fs_lookups.meaning as status',
    ];


    protected array $orderColumns = [
        'fs_requests.request_date',
        'total_pieces',
    ];

    protected array $searchColumns = [
        'fs_requests.request_num',
        'fs_requests.request_date',
        'fs_lookups.meaning',
    ];


    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    protected function query()
    {
        return LoadRequest::query();
    }

    protected function applyJoins($query)
    {
        return $query
            ->leftJoin('fs_request_lines', 'fs_requests.request_id', '=', 'fs_request_lines.request_id')
            ->leftJoin('fs_lookups', 'fs_requests.status', '=', 'fs_lookups.lookup_code')
            ->leftJoin('fs_i_lkp_products', function($join) {
                $join->on('fs_request_lines.product_id', '=', 'fs_i_lkp_products.product_id')
                    ->on('fs_requests.warehouse_id', '=', 'fs_i_lkp_products.warehouse_id');
            })
            ->leftJoin('fs_i_lkp_uom_convers', function($join) {
                $join->on('fs_request_lines.product_id', '=', 'fs_i_lkp_uom_convers.product_id')
                    ->on('fs_i_lkp_uom_convers.FROM_UOM_ID', '=', 'fs_i_lkp_products.PRIM_UOM_ID')
                    ->on('fs_i_lkp_uom_convers.TO_UOM_ID', '=',
                        DB::raw('COALESCE(fs_i_lkp_products.SEC_UOM_ID, '.LoadRequestsConstants::EACH_UOM.')'));
            });
    }

    protected function getTotalRecords(): int
    {
        $query = $this->query()
            ->select(DB::raw('COUNT(DISTINCT fs_requests.request_id) as rows_count'));

        $this->applyJoins($query);
        $this->handleSearchQuery($query);

        return (int)$query->first()->rows_count;
    }

    protected function handleSearchQuery($query)
    {
        if (!empty(trim($this->getSearchText()))) {
            $searchColumns = $this->searchColumns;
            $searchText = strtoupper($this->getSearchText());
            $query->where(
                function ($q) use ($searchColumns, $searchText) {
                    foreach ($searchColumns as $column) {
                        $q->orWhere(DB::raw("upper($column)"), "like", "%" . $searchText . "%");
                    }
                }
            );
        }

        $this->handleCustomSearchQuery($query);
        return $query;
    }


    protected function getRecordsData(): Collection
    {
        $query = $this->query()
            ->select($this->selectedColumns)
            ->selectRaw('COUNT(DISTINCT fs_request_lines.line_id) as items')
            ->selectRaw('SUM(DISTINCT fs_request_lines.quantity) as total_pieces')
            ->selectRaw('MAX(fs_i_lkp_uom_convers.CONVERSION_RATE) as conversion_rate')
            ->selectRaw('MAX(fs_i_lkp_products.PRIM_UOM_ID) as primary_uom_id')
            ->selectRaw('MAX(COALESCE(fs_i_lkp_products.SEC_UOM_ID, '.LoadRequestsConstants::EACH_UOM.')) as secondary_uom_id');

        $this->applyJoins($query);
        $query->groupBy(
            'fs_requests.request_id',
            'fs_requests.request_num',
            'fs_requests.request_date',
            'fs_lookups.meaning'
        )
            ->orderBy($this->getOrderColumnName(), $this->getOrderType())
            ->skip($this->getStart())
            ->take($this->getPageLength());

        $this->handleSearchQuery($query);

        return $query->get();
    }

    protected function handleCustomSearchQuery($query)
    {
        if ($this->request->has('status')) {
            $statuses = (array) $this->request->input('status');

            $statuses = array_filter($statuses);

            if (!empty($statuses)) {
                $query->whereIn('fs_lookups.meaning', $statuses);
            }
        }

        if ($this->request->has('today')) {
            $todayValues = (array) $this->request->input('today');

            if (in_array('today', $todayValues)) {
                $query->whereDate('fs_requests.request_date', '=', DB::raw('TRUNC(SYSDATE)'));
            }
        }

        if ($this->request->has('direction')) {
            $direction= (string) $this->request->input('direction');

            if(!empty($direction)) {
                $query->where('fs_requests.direction', $direction);
            }
        }

        return $query;
    }

    public function getAllData(): JsonResponse
    {
        $totalRecords = $this->getTotalRecords();
        return response()->json(
            [
                'draw' => $this->getDraw(),
                'iTotalRecords' => $totalRecords,
                'iTotalDisplayRecords' => $totalRecords,
                'aaData' => $this->getRecordsData()
            ]
        )->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Expose-Headers', 'Authorization');
    }

    private function existInputVal($input): bool
    {
        return !in_array($this->request->input($input), ["0", "all"]) && $this->request->input($input) != null;
    }
}
