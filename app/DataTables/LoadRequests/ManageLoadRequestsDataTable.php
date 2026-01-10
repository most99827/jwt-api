<?php

namespace App\DataTables\LoadRequests;

use App\DataTables\DataTables;
use App\Models\LoadRequests\LoadRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ManageLoadRequestsDataTable extends DataTables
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
            ->leftJoin('fs_lookups', 'fs_requests.status', '=', 'fs_lookups.lookup_code');
    }

    protected function getTotalRecords(): int
    {
        $query = $this->query()->select(DB::raw('count(*) as rows_count'));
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
            ->selectRaw('COUNT(fs_request_lines.line_id) as items')
            ->selectRaw('SUM(fs_request_lines.quantity) as total_pieces')
            ->selectRaw("'' as total_cartoons");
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
