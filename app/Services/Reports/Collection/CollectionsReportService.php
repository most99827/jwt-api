<?php

namespace App\Services\Reports\Collection;

use App\Services\Reports\ReportDataTableSharedLogic;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class CollectionsReportService extends ReportDataTableSharedLogic
{
    protected function getQuery(): Builder
    {
        $query = DB::table('v_collections_report')
            ->select($this->getSelectColumns());

        $salesrepId = auth('api')->user()->salesrep_id;

        if (!is_null($salesrepId)) {
            $query->where('salesrep_id', $salesrepId);
        }

        return $query;
    }

    protected function getSelectColumns(): array
    {
        return [
            'receipt_num',
            'receipt_date',
            'currency_code',
            'amount',
            'paid_amount',
            'payment_method_name',
            'customer_name',
            'site_name',
            'charge',
            'reference_no',
        ];
    }

    protected function getFilters(): array
    {
        return [
            'search_date_from'   => fn($query, $value) => $query->whereDate('receipt_date', '>=', $value),
            'search_date_to'     => fn($query, $value) => $query->whereDate('receipt_date', '<=', $value),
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
                'receipt_num'         => $record->receipt_num,
                'receipt_date'        => $record->receipt_date,
                'currency_code'       => $record->currency_code,
                'amount'              => $record->amount,
                'paid_amount'         => $record->paid_amount,
                'payment_method_name' => $record->payment_method_name,
                'customer_name'       => $record->customer_name,
                'site_name'           => $record->site_name,
                'charge'              => $record->charge,
                'reference_no'        => $record->reference_no,
            ];
        });
    }
}
