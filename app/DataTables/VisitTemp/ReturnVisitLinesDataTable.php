<?php

namespace App\DataTables\VisitTemp;

use Illuminate\Http\Request;
use App\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class ReturnVisitLinesDataTable extends DataTables
{
    protected array $selectedColumns = [
        'fs_sales_order_lines.line_id',
        'fs_sales_order_lines.order_id',
        'fs_i_lkp_products.product_code',
        'fs_i_lkp_products.product_name',
        'fs_i_lkp_uoms.uom_code',
        'fs_i_lkp_uoms.uom_name',
        'fs_sales_order_lines.ordered_quantity',
        'fs_sales_order_lines.shipped_quantity',
        'fs_sales_order_lines.unit_price',
        'fs_sales_order_lines.sales_price',
        'fs_sales_order_lines.status as order_line_status',
        'fs_sales_order_lines.line_amount',
        'fs_sales_order_lines.status',
        'fs_sales_order_lines.return_reason',

        'fs_sales_order_lines.created_at as order_line_visit_created_at',
        'fs_sales_order_lines.updated_at as order_line_visit_updated_at',
        'creator_salesrep.salesrep_name as order_line_visit_created_by',
        'updater_salesrep.salesrep_name as order_line_visit_updated_by',
    ];

    protected array $orderColumns = [
        'fs_sales_order_lines.line_id',
        'fs_sales_order_lines.order_id',
        'fs_i_lkp_products.product_code',
        'fs_i_lkp_products.product_name',
        'fs_i_lkp_uoms.uom_code',
        'fs_i_lkp_uoms.uom_name',
        'fs_sales_order_lines.ordered_quantity',
        'fs_sales_order_lines.shipped_quantity',
        'fs_sales_order_lines.unit_price',
        'fs_sales_order_lines.sales_price',
        'fs_sales_order_lines.status',
        'fs_sales_order_lines.return_reason',
        'fs_sales_order_lines.line_amount',
    ];

    protected array $searchColumns = [
        'fs_sales_order_lines.line_id',
        'fs_sales_order_lines.order_id',
        'fs_i_lkp_products.product_name',
        'fs_i_lkp_uoms.uom_code',
        'fs_i_lkp_uoms.uom_name',
    ];

    protected array $integerColumns = [
        'fs_sales_order_lines.line_id',
        'fs_sales_order_lines.order_id',
    ];


    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    protected function baseQuery()
    {
        return DB::table('fs_sales_order_lines')
            ->join('fs_i_lkp_products', function ($join) {
                $join->on('fs_sales_order_lines.product_id', '=', 'fs_i_lkp_products.product_id')
                    ->on('fs_sales_order_lines.warehouse_id', '=', 'fs_i_lkp_products.warehouse_id');
            })

            ->leftJoin('fs_i_lkp_uoms', 'fs_sales_order_lines.uom_id', '=', 'fs_i_lkp_uoms.uom_id')

            ->leftJoin('t_users as creator', 'fs_sales_order_lines.created_by', '=', 'creator.user_id')
            ->leftJoin('t_users as updater', 'fs_sales_order_lines.updated_by', '=', 'updater.user_id')

            ->leftJoin('fs_i_lkp_salesreps as creator_salesrep', 'creator.salesrep_id', '=', 'creator_salesrep.salesrep_id')
            ->leftJoin('fs_i_lkp_salesreps as updater_salesrep', 'updater.salesrep_id', '=', 'updater_salesrep.salesrep_id');
    }

    protected function getTotalRecords()
    {
        $query = $this->baseQuery()
            ->selectRaw('COUNT(DISTINCT fs_sales_order_lines.line_id) as rows_count');

        $this->handleSearchQuery($query);

        return $query->first()->rows_count ?? 0;
    }

    protected function handleSearchQuery($query)
    {
        if ($this->request->filled('orderId')) {
            $query->where('fs_sales_order_lines.order_id', $this->request->orderId);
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
            ->distinct()
            ->orderBy(
                $this->getOrderColumnName() ?? 'fs_sales_order_lines.line_id',
                $this->getOrderType() ?? 'desc'
            )
            ->skip($this->getStart())
            ->take($this->getPageLength());

        $this->handleSearchQuery($query);

        return $query->get();
    }

    public function getAllData(): \Illuminate\Http\JsonResponse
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
                'line_id' => $record->line_id,
                'order_id' => $record->order_id,
                'product_code' => $record->product_code,
                'product_name' => $record->product_name,
                'uom_code' => $record->uom_code,
                'uom_name' => $record->uom_name,
                'ordered_quantity' => $record->ordered_quantity,
                'shipped_quantity' => $record->shipped_quantity,
                'unit_price' => $record->unit_price,
                'sales_price' => $record->sales_price,
                'status' => $record->order_line_status,
                'return_reason' => $record->return_reason,
                'line_amount' => $record->line_amount,
                'order_line_visit_created_at' => $record->order_line_visit_created_at,
                'order_line_visit_updated_at' => $record->order_line_visit_updated_at,
                'order_line_visit_created_by' => $record->order_line_visit_created_by,
                'order_line_visit_updated_by' => $record->order_line_visit_updated_by,
            ];
        }
        return $data;
    }
}
