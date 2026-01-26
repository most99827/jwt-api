<?php

declare(strict_types=1);

namespace App\DataTables\Inventory;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use App\DataTables\DataTables;
use App\Models\Views\VantSockView;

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

    protected function query()
    {
        return VantSockView::query()
            ->where('prim_quantity', '>', 0)
            ->where('salesrep_id', auth('api')->user()->salesrep_id);
    }

    protected function getTotalRecords(): int
    {
        $query = $this->query();
        $this->handleSearchQuery($query);
        return (int) $query->count();
    }


    protected function handleSearchQuery($query)
    {
        $searchText = trim($this->getSearchText());

        if (!empty($searchText)) {
            $upperSearch = strtoupper($searchText);

            $query->where(function ($q) use ($upperSearch) {
                foreach ($this->searchColumns as $column) {
                    $actualColumn = explode(' as ', $column)[0];
                    $q->orWhere(DB::raw("upper($actualColumn)"), "like", "%$upperSearch%");
                }
            });
        }
        return $query;
    }

    protected function getRecordsData(): Collection
    {
        $query = $this->query()->select($this->selectedColumns);
        $this->handleSearchQuery($query);

        return $query->orderBy($this->getOrderColumnName(), $this->getOrderType())
            ->skip($this->getStart())
            ->take($this->getPageLength())
            ->get();
    }
}
