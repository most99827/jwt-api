<?php

namespace App\DataTables\Visits;

use Illuminate\Http\Request;
use App\DataTables\DataTables;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ActivityVisitDataTable extends DataTables
{
    protected array $selectedColumns = [
        "fs_visit_activities.id",
        "fs_visit_activities.visit_id",
        "fs_visit_activities.module_code",
        "fs_lkp_sales_activities.activity_id",
        "fs_lkp_sales_activities.description",
        "fs_visit_activities.notes"
    ];

    protected array $orderColumns = [
        "fs_visit_activities.id",
        "fs_visit_activities.module_code",
        "fs_lkp_sales_activities.description",
        "fs_visit_activities.notes"
    ];

    protected array $searchColumns = [
        "fs_visit_activities.module_code",
        "fs_lkp_sales_activities.description",
        "fs_visit_activities.notes"
    ];

    protected array $integerColumns = [
        "fs_visit_activities.id",
        "fs_lkp_sales_activities.activity_id"
    ];

    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    protected function baseQuery()
    {
        return DB::table('fs_visit_activities')
            ->join('fs_sales_visits','fs_sales_visits.visit_id','=','fs_visit_activities.visit_id')

            ->join('fs_lkp_sales_activities', function ($join) {
                $join->on('fs_visit_activities.activity_id','=','fs_lkp_sales_activities.activity_id')
                    ->whereColumn('fs_visit_activities.module_code','fs_lkp_sales_activities.activity_code')
                    ->where('fs_lkp_sales_activities.is_main_activity', 'N');
            });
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
        if ($this->request->filled('visitId')) {
            $query->where('fs_visit_activities.visit_id', $this->request->visitId);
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
            ->orderBy(
                $this->getOrderColumnName() ?? 'fs_visit_activities.id',
                $this->getOrderType() ?? 'desc'
            )
            ->skip($this->getStart())
            ->take($this->getPageLength());

        $this->handleSearchQuery($query);

        return $query->get();
    }

    public function getAllData(): JsonResponse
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
                'visit_id'     => $record->visit_id,
                'activity_id'  => $record->activity_id,
                'module_code'  => $record->module_code,
                'description'  => $record->description,
                'notes'        => $record->notes,
            ];
        }

        return $data;
    }
}
