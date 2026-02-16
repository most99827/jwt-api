<?php declare(strict_types=1);

namespace App\DataTables;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductDataTable extends DataTables
{
    public array $selectedColumns = [
        'fs_i_lkp_products.product_id',
        'fs_i_lkp_products.product_code',
        'fs_i_lkp_products.product_name',
        'fs_i_lkp_products.inv_category'
    ];

    public array $orderColumns = [
        'fs_i_lkp_products.product_code',
        'fs_i_lkp_products.product_name',
        'fs_i_lkp_products.inv_category'
    ];

    public array $searchColumns = [
        'fs_i_lkp_products.product_code',
        'fs_i_lkp_products.product_name',
        'fs_i_lkp_products.inv_category'
    ];

    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->setSelectedColumns();
    }

    private function setSelectedColumns(): void
    {
        if ($this->request->has('price_list_id') && $this->request->integer('price_list_id') > 0) {
            $this->selectedColumns = array_merge(
                $this->selectedColumns,
                [
                    'fs_customer_prices_v.uom_code',
                    'fs_customer_prices_v.unit_price',
                    'fs_customer_prices_v.list_name',
                    'fs_customer_prices_v.currency_code',
                ]
            );
            return;
        }

        if (($this->request->has('price_list_id') && $this->request->integer('price_list_id') === 0) || $this->request->has('segment')) {
            $this->selectedColumns = array_merge(
                $this->selectedColumns,
                [
                    'fs_segment_prices_v.uom_code',
                    'fs_segment_prices_v.unit_price',
                    'fs_segment_prices_v.list_name',
                    'fs_segment_prices_v.currency_code',
                ]
            );
        }

    }

    protected function query(): Builder
    {
        return DB::table('fs_i_lkp_products')->distinct()->where('fs_i_lkp_products.warehouse_id',
            auth()->user()->warehouse_id);
    }

    protected function getTotalRecords(): int
    {
        $query = $this->query()->select(DB::raw('COUNT(DISTINCT fs_i_lkp_products.product_id) as rows_count'));
        $this->handleSearchQuery($query);
        return (int) $query->first()->rows_count;
    }

    protected function handleSearchQuery($query)
    {
        if (!empty(trim($this->getSearchText()))) {
            $searchColumns = $this->searchColumns;
            $searchText = $this->getSearchText();
            $query->where(function ($q) use ($searchColumns, $searchText) {
                $q->where(DB::raw("upper($searchColumns[0])"), "like", "%".strtoupper($searchText)."%");
                foreach ($searchColumns as $column) {
                    $columnArray = explode(' as ', $column);
                    $q->orWhere(DB::raw("upper($columnArray[0])"), "like", "%".strtoupper($this->getSearchText())."%");
                }
            });
        }
        $this->handleCustomSearchQuery($query);
        return $query;
    }

    protected function getRecordsData(): Collection
    {
        $query = $this->query()
            ->select($this->selectedColumns)
            ->orderBy($this->getOrderColumnName(), $this->getOrderType())
            ->skip($this->getStart())
            ->take($this->getPageLength());
        $this->handleSearchQuery($query);
        return $query->get();
    }

    protected function handleCustomSearchQuery($query)
    {
        return $query
            ->when($this->request->has('price_list_id') && $this->request->integer('price_list_id') > 0,
                function ($query) {
                    $query->join('fs_customer_prices_v', function ($join) {
                        $join->on('fs_i_lkp_products.product_id', '=', 'fs_customer_prices_v.product_id')
                            ->on('fs_i_lkp_products.warehouse_id', '=', 'fs_customer_prices_v.warehouse_id');
                    });
                })
            ->when(($this->request->has('price_list_id') && $this->request->integer('price_list_id') === 0) || $this->request->has('segment'),
                function ($query) {
                    $query->join('fs_segment_prices_v', function ($join) {
                        $join->on('fs_i_lkp_products.product_id', '=', 'fs_segment_prices_v.product_id')
                            ->on('fs_i_lkp_products.warehouse_id', '=', 'fs_segment_prices_v.warehouse_id')
                            ->where('fs_segment_prices_v.segment_code', '=',
                                $this->request->has('price_list_id') ? $this->request->string('class_code')->value() : $this->request->string('segment')->value());
                    });
                })
            ->when($this->request->has('product_id'), function ($query) {
                $query->where('fs_i_lkp_products.product_id', $this->request->integer('product_id'));
            });
    }

    public function getAllData(): JsonResponse
    {
        $totalRecords = $this->getTotalRecords();
        return response()->json([
            'draw' => $this->getDraw(),
            'iTotalRecords' => $totalRecords,
            'iTotalDisplayRecords' => $totalRecords,
            'aaData' => $this->getRecordsData()
        ]);
    }
}