<?php

declare(strict_types=1);

namespace App\DataTables\Users;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Http\JsonResponse;
use App\DataTables\DataTables;
use Illuminate\Http\Request;
use App\Models\User;

class UsersDataTable extends DataTables
{
    protected array $selectedColumns = [
        't_users.*',
    ];

    protected array $orderColumns = [
        't_users.username',
    ];

    protected array $searchColumns = [
        't_users.username',
    ];


    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    protected function query()
    {
        return User::query();
    }

    protected function getTotalRecords(): int
    {
        $query = $this->query()->select(DB::raw('count(*) as rows_count'));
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
        $query = $this->query()->select($this->selectedColumns)
            ->skip($this->getStart())
            ->take($this->getPageLength())
            ->orderBy($this->getOrderColumnName(), $this->getOrderType());
        $this->handleSearchQuery($query);
        return $query->get();
    }

    protected function handleCustomSearchQuery($query)
    {
        if ($this->existInputVal("username")) {
            $query->where("t_users.username", '=', $this->request->input('username'));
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
