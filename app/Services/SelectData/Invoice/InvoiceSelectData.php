<?php declare(strict_types=1);

namespace App\Services\SelectData\Invoice;

use App\Services\SelectData\SelectDataSharedLogic;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class InvoiceSelectData extends SelectDataSharedLogic
{
    protected function getQuery(): object
    {
        return DB::table('fs_transactions')->where('site_id', request('site_id'));
    }

    protected function getFilters(): array
    {
        return [
            'fs_transactions.trx_number'
        ];
    }

    protected function getSelectColumns(): array
    {
        return [
            'fs_transactions.transaction_id',
            'fs_transactions.trx_number',
            'fs_transactions.order_date',
            'fs_transactions.total_amount',
            'fs_transactions.currency_code',
        ];
    }

    protected function transformData($records): array
    {
        return $records->map(function ($record) {
            return [
                'id'    => $record->transaction_id,
                'text'  => $record->trx_number .' '. Carbon::parse($record->order_date)->format('d/m/Y') .' '. $record->total_amount .' '. $record->currency_code,
            ];
        })->toArray();
    }
}
