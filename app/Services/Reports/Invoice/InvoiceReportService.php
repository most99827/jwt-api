<?php

namespace App\Services\Reports\Invoice;

use App\Services\Reports\ReportDataTableSharedLogic;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use App\Enums\TDXClass;

class InvoiceReportService extends ReportDataTableSharedLogic
{
    protected function getQuery(): Builder
    {
        $query = DB::table('v_invoices_report')
            ->select($this->getSelectColumns());

//        $query->where('trx_class', TDXClass::INV->value);

        $salesrepId = auth('api')->user()->salesrep_id;

        if (!is_null($salesrepId)) {
            $query->where('salesrep_id', $salesrepId);
        }

        return $query;
    }

    protected function getSelectColumns(): array
    {
        return [
            'trx_number',
            'trx_date',
            'trx_class',
            'salesrep_id',
            'currency_code',
            'total_amount',
            'due_date',
            'remain_amount',
            'is_paid',
            'order_number',
            'customer_name',
            'customer_id',
            'site_name',
            'site_id',
        ];
    }

    protected function getFilters(): array
    {
        return [
            'search_date_from'   => fn($query, $value) => $query->whereDate('trx_date', '>=', $value),
            'search_date_to'     => fn($query, $value) => $query->whereDate('trx_date', '<=', $value),
            'search_customer_id' => fn($query, $value) => $query->where('customer_id', $value),
            'search_site_id'     => fn($query, $value) => $query->where('site_id', $value),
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
                'trx_number'    => $record->trx_number,
                'trx_date'      => $record->trx_date,
                'trx_class'     => $record->trx_class,
                'currency_code' => $record->currency_code,
                'total_amount'  => $record->total_amount,
                'due_date'      => $record->due_date,
                'remain_amount' => $record->remain_amount,
                'is_paid'       => $record->is_paid,
                'order_number'  => $record->order_number,
                'customer_name' => $record->customer_name,
                'site_name'     => $record->site_name,
            ];
        });
    }
}
