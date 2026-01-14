<?php

declare(strict_types=1);

namespace App\DataTables\Inventory;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use App\DataTables\DataTables;
use Illuminate\Http\Request;

class VanStockDataTable extends DataTables
{
    protected array $selectedColumns = [
        'vs.source_code',
        'vs.source_name',
        'vs.prim_quantity',
        'vs.sec_quantity',
        'prim_uom.uom_name as prim_uom_name',
        'sec_uom.uom_name as sec_uom_name',
        'p.inv_category'
    ];

    protected array $orderColumns = [
        'vs.source_code',
        'vs.source_name',
        'vs.prim_quantity',
        'vs.sec_quantity',
        'prim_uom.uom_name as prim_uom_name',
        'sec_uom.uom_name as sec_uom_name',
        'p.inv_category'
    ];

    protected array $searchColumns = [
        'vs.source_code',
        'vs.source_name',
        'vs.prim_quantity',
        'vs.sec_quantity',
        'prim_uom.uom_name as prim_uom_name',
        'sec_uom.uom_name as sec_uom_name',
        'p.inv_category'
    ];

    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    protected function query()
    {
        return DB::table('fs_van_stock as vs')
            ->join('fs_i_lkp_uoms as prim_uom', 'vs.prim_uom_id', '=', 'prim_uom.uom_id')
            ->leftJoin('fs_i_lkp_uoms as sec_uom', 'vs.sec_uom_id', '=', 'sec_uom.uom_id')
            ->join('fs_i_lkp_products as p', 'p.product_id', '=', 'vs.product_id')
            ->distinct('vs.product_id');
    }


    protected function getTotalRecords(): int
    {
        $query = $this->query()
            ->select(DB::raw('COUNT(DISTINCT vs.product_id) as rows_count'));

        $this->handleSearchQuery($query);
        return (int) $query->first()->rows_count;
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
