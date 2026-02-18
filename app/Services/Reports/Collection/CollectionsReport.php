<?php

namespace App\Services\Reports\Collection;

use App\Services\Reports\ReportDataTableSharedLogic;
use Illuminate\Database\Query\Builder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CollectionsReport extends ReportDataTableSharedLogic
{
    protected function getQuery(): Builder
    {
        return DB::table('fs_collections')
            ->join('fs_collection_payments', 'fs_collection_payments.collection_id', '=', 'fs_collections.receipt_id')
            ->join('t_lkp_payment_methods', 'fs_collection_payments.payment_method_id', '=', 't_lkp_payment_methods.payment_method_id')
            ->join('fs_i_lkp_customers', 'fs_i_lkp_customers.customer_id', '=', 'fs_collections.customer_id')
            ->join('fs_i_lkp_customer_sites', 'fs_i_lkp_customer_sites.site_id', '=', 'fs_collections.site_id')
            ->where([
                'fs_collections.salesrep_id' => auth('api')->user()->salesrep_id,
            ])->select($this->getSelectColumns());
    }

    protected function getSelectColumns(): array
    {
        return [
            'fs_collections.receipt_number',
            'fs_collections.receipt_date',
            'fs_collections.currency_code',
            'fs_collections.amount',
            'fs_collection_payments.paid_amount',
            't_lkp_payment_methods.payment_method_name',
            'fs_i_lkp_customers.customer_name',
            'fs_i_lkp_customer_sites.site_name'
        ];
    }


    protected function getFilters(): array
    {
        return [
            'from_date' => function ($query, $date) {
                return $query->where('fs_collections.receipt_date', '>=', Carbon::parse($date));
            },
            'to_date' => function ($query, $date) {
                return $query->where('fs_collections.receipt_date', '<=', Carbon::parse($date));
            },
            'customer_id' => function ($query, $search) {
                return $query->where('fs_collections.customer_id', $search);
            },
            'site_id' => function ($query, $search) {
                return $query->where('fs_collections.site_id', $search);
            }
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
        return $records->transform(function ($record) use () {

            return [
                'receipt_number' => $record->receipt_number,
                'receipt_date' => $record->receipt_date,
                'currency_code' => $record->currency_code,
                'amount' => $record->amount,
                'paid_amount' => $record->paid_amount,
                'payment_method_name' => $record->payment_method_name,
                'customer_name' => $record->customer_name,
                'site_name' => $record->site_name,
            ];
        });
    }
}
