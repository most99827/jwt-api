<?php declare(strict_types=1);

namespace App\DataTables;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductDataTable extends DataTables
{
    protected array $selectedColumns = [
        'v_products.product_id',
        'v_products.product_code',
        'v_products.product_name',
        'v_products.inv_category'
    ];

    protected array $orderColumns = [
        'v_products.product_code',
        'v_products.product_name',
        'v_products.inv_category'
    ];

    protected array $searchColumns = [
        'v_products.product_code',
        'v_products.product_name',
        'v_products.inv_category'
    ];

    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    protected function query(): Builder
    {
        return DB::table('v_products')->distinct()->where('warehouse_id',auth()->user()->warehouse_id);
    }

    protected function getTotalRecords(): int
    {
        $query = $this->query()->select(DB::raw('COUNT(DISTINCT product_id) as rows_count'));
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
        return $query->when($this->request->integer('customer_id'), function ($query, $customerId) {
            return $query->where('v_products.customer_id', $customerId);
        })
            ->when($this->request->integer('product_id'), function ($query, $productId) {
                return $query->where('v_products.product_id', $productId);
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