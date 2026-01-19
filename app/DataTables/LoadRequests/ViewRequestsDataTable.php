<?php

namespace App\DataTables\LoadRequests;

use App\DataTables\DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ViewRequestsDataTable extends DataTables
{
    protected array $selectedColumns = [
        'request_id',
        'request_num',
        'request_date',
        'status',
        'is_latest',
        'items',
        'total_pieces',
        'conversion_rate',
        'primary_uom_id',
        'secondary_uom_id',
        'from_uom_code',
        'to_uom_code',
        'primary_qty',
        'secondary_qty',
    ];

    protected array $orderColumns = [
        'request_date',
    ];

    protected array $searchColumns = [
        'request_num',
        'request_date',
        'status',
    ];

    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    protected function query()
    {
        return DB::table('V_LOAD_REQUESTS_V2');
    }

    protected function getTotalRecords(): int
    {
        $query = $this->query()
            ->select(DB::raw('COUNT(DISTINCT request_id) as rows_count'));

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
            ->select($this->selectedColumns);

        $this->handleSearchQuery($query);

        $query->orderBy($this->getOrderColumnName(), "DESC")
            ->skip($this->getStart())
            ->take($this->getPageLength());

        return $query->get();
    }

    protected function handleCustomSearchQuery($query)
    {
        if ($this->request->has('status_pending')) {
            $statuses = (string) $this->request->input('status_pending');
            if (!empty($statuses)) {
                $query->where('status', $statuses);
            }
        }
       
        if ($this->request->has('status_closed')) {
            $statuses = (string) $this->request->input('status_closed');
            if (!empty($statuses)) {
                $query->where('status', $statuses);
            }
        }

        if ($this->request->has('today')) {
            $todayValues = (int) $this->request->input('today');

            if ($todayValues === 1) {
                $query->whereDate('request_date', '=', DB::raw('TRUNC(SYSDATE)'));
            }
        }

        if ($this->request->has('direction')) {
            $direction = (string) $this->request->input('direction');

            if (!empty($direction)) {
                $query->where('direction', $direction);
            }
        }


        return $query;
    }
}
