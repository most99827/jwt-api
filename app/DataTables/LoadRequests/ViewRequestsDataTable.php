<?php

namespace App\DataTables\LoadRequests;

use App\DataTables\DataTables;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Enums\RequestStatus;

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

    protected function query()
    {
        return DB::table('V_LOAD_REQUESTS_V2')
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->where('is_latest', 'Yes');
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
        return $query
            ->when($this->request->filled('status_pending'), function ($q) {
                $q->where('status_code', RequestStatus::PENDING_APPROVAL->value);
            })
            ->when($this->request->filled('status_closed'), function ($q) {
                $q->where('status_code', RequestStatus::CLOSED->value);
            })
            ->when($this->request->filled('today'), function ($q) {
                $q->whereDate('request_date', '=', DB::raw('TRUNC(SYSDATE)'));
            })
            ->when($this->request->input('direction'), function ($q) {
                $q->where('direction', $this->request->input('direction'));
            });
    }
}
