<?php

namespace App\Services\Reports\SalesOrder;

use App\Services\Reports\ReportDataTableSharedLogic;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use App\Enums\OrderCategory;

class SalesOrderReportService extends ReportDataTableSharedLogic
{
    public function __construct(private readonly ?string $type = null) {}

    protected function getQuery(): Builder
    {
        $query = DB::table('v_sales_orders')
            ->select($this->getSelectColumns());

        $salesrepId = auth('api')->user()->salesrep_id;

        if (!is_null($salesrepId)) {
            $query->where('salesrep_id', $salesrepId);
        }

        if (!is_null($this->type)) {
            $categoryMap = [
                'order'      => OrderCategory::ORDER->value,
                'return'     => OrderCategory::RETURN->value
            ];

            if (array_key_exists($this->type, $categoryMap)) {
                $query->where('category', $categoryMap[$this->type]);
            }
        }

        return $query;
    }

    protected function getSelectColumns(): array
    {
        return [
            'order_id',
            'order_number',
            'order_date',
            'status',
            'category',
            'total_amount',
            'salesrep_id',
            'customer_name',
            'customer_id',
            'site_name',
            'site_id',
            'list_name',
            'line_id',
            'product_name',
            'ordered_quantity',
            'shipped_quantity',
            'unit_price',
            'sales_price',
            'line_amount',
            'return_reason',
            'uom_code',
        ];
    }

    protected function getFilters(): array
    {
        return [
            'search_date_from' => fn($query, $value) =>
            $query->whereDate('order_date', '>=', $value),

            'search_date_to' => fn($query, $value) =>
            $query->whereDate('order_date', '<=', $value),

            'search_customer_id' => fn($query, $value) =>
            $query->where('customer_id', $value),

            'search_site_id' => fn($query, $value) =>
            $query->where('site_id', $value),
        ];
    }

    public function applyFilters(array $filters, $query): Builder
    {
        foreach ($filters as $input => $filter) {
            $query->when($this->existInputVal(request()->input($input)), function ($query) use ($filter, $input) {
                is_callable($filter)
                    ? $filter($query, request()->input($input))
                    : $query->where($filter, request()->input($input));
            });
        }

        return $query;
    }

    private function existInputVal($value): bool
    {
        return !in_array($value, ["0", "all"]) && $value != null;
    }

    protected function transformData($records)
    {
        return $records->transform(function ($record) {
            return [
                'order_number'     => $record->order_number,
                'order_date'       => $record->order_date,
                'status'           => $record->status,
                'category'         => $record->category,
                'total_amount'     => $record->total_amount,
                'customer_name'    => $record->customer_name,
                'site_name'        => $record->site_name,
                'price_list'       => $record->list_name,
                'product_name'     => $record->product_name,
                'ordered_quantity' => $record->ordered_quantity,
                'shipped_quantity' => $record->shipped_quantity,
                'unit_price'       => $record->unit_price,
                'sales_price'      => $record->sales_price,
                'line_amount'      => $record->line_amount,
                'return_reason'    => $record->return_reason,
                'uom_code'         => $record->uom_code,
            ];
        });
    }
}
