<?php declare(strict_types=1);

namespace App\DataTables;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductDataTable extends DataTables
{
    private array $warehouseMap = [];

    protected string $table = 'v_products';

    protected array $selectedColumns = [
        'v_products.warehouse_id',
        'v_products.product_id',
        'v_products.product_code',
        'v_products.product_name'
    ];

    protected array $orderColumns = [
        'v_products.product_name',
    ];

    protected array $searchColumns = [
        'v_products.product_name'
    ];

    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->setTable();
    }

    private function setTable(): void
    {
        if ($this->request->has('customer_id')) {
            $this->table = 'fs_customer_prices_v';
            $this->selectedColumns = [
                'fs_customer_prices_v.warehouse_id',
                'fs_customer_prices_v.product_id',
                'fs_customer_prices_v.product_code',
                'fs_customer_prices_v.product_name'
            ];
            $this->orderColumns = [
                'fs_customer_prices_v.product_name',
            ];
            $this->searchColumns = [
                'fs_customer_prices_v.product_name'
            ];
        }
    }

    protected function query(): Builder
    {
        return DB::table($this->table);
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
            return $query->where('customer_id', $customerId);
        })
            ->when($this->request->integer('product_id'), function ($query, $productId) {
                return $query->where('product_id', $productId);
            });
    }

    public function getAllData(): JsonResponse
    {
        $totalRecords = $this->getTotalRecords();
        return response()->json([
            'draw' => $this->getDraw(),
            'iTotalRecords' => $totalRecords,
            'iTotalDisplayRecords' => $totalRecords,
            'aaData' => $this->decorateLines($this->getRecordsData())
        ]);
    }

    protected function decorateLine(object $line): object
    {
//        if ($this->request->has('customer_id') && is_null($line->warehouse_id)) {
//            $line->warehouse_id = $this->warehouseMap[$line->product_id] ?? null;
//        }
        return $line;
    }

    protected function decorateLines(Collection $records): Collection
    {
//        if ($this->request->has('customer_id')) {
//            $productIds = $records->whereNull('warehouse_id')->pluck('product_id')->unique()->toArray();
//            if (!empty($productIds)) {
//                $this->warehouseMap = DB::table('v_products')
//                    ->whereIn('product_id', $productIds)
//                    ->pluck('warehouse_id', 'product_id')
//                    ->toArray();
//            }
//        }
        return $records->map(fn($line) => $this->decorateLine($line));
    }
}