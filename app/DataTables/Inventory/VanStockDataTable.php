<?php

declare(strict_types=1);

namespace App\DataTables\Inventory;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use App\DataTables\DataTables;
use Illuminate\Http\Request;
use App\Models\Views\VantSockView;
use Illuminate\Support\Facades\Auth;

class VanStockDataTable extends DataTables
{
    protected array $selectedColumns = [
        'product_code',
        'product_name',
        'prim_quantity',
        'sec_quantity',
        'prim_uom_code',
        'sec_uom_code',
        'inv_category'
    ];

    protected array $orderColumns = [
        'product_code',
        'product_name',
        'prim_quantity',
        'sec_quantity',
        'prim_uom_code',
        'sec_uom_code',
        'inv_category'
    ];

    protected array $searchColumns = [
        'product_code',
        'product_name',
        'prim_quantity',
        'sec_quantity',
        'prim_uom_code',
        'sec_uom_code',
        'inv_category'
    ];

    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    protected function query()
    {
        /** @var \App\Models\Setup\User|null $user */
        $user = Auth::user();
        $van = $user?->van()?->first();

        return VantSockView::query()
            ->where([
                'warehouse_id' => $van?->warehouse_id,
                'van_id' => $van?->van_id
            ]);
    }


    protected function getTotalRecords(): int
    {
        $query = $this->query();
        $this->handleSearchQuery($query);
        return (int) $query->count();
    }


    protected function handleSearchQuery($query)
    {
        if (!empty(trim($this->getSearchText()))) {
            $searchColumns = $this->searchColumns;
            $searchText = $this->getSearchText();
            $query->where(function ($q) use ($searchColumns, $searchText) {
                $q->where(DB::raw("upper($searchColumns[0])"), "like", "%" . strtoupper($searchText) . "%");
                foreach ($searchColumns as $column) {
                    $columnArray = explode(' as ', $column);
                    $q->orWhere(DB::raw("upper($columnArray[0])"), "like", "%" . strtoupper($this->getSearchText()) . "%");
                }
            });
        }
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
}
