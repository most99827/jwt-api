<?php declare(strict_types=1);

namespace App\Services\SelectData\Invoice;

use App\Services\SelectData\SelectDataSharedLogic;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Enums\TDXClass;

class InvoiceSelectData extends SelectDataSharedLogic
{
    protected function getQuery(): object
    {
        return DB::table('fs_transactions')
            ->where('fs_transactions.trx_class', TDXClass::INV->value)
            ->where('fs_transactions.site_id', request('data.site_id'))
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('fs_transaction_lines tl')
                    ->leftJoin(DB::raw('(SELECT ref_invoice_line_id, SUM(ordered_quantity) as returned_qty 
                                         FROM fs_sales_order_lines 
                                         GROUP BY ref_invoice_line_id) returned_data'),
                        'returned_data.ref_invoice_line_id', '=', 'tl.trx_line_id')
                    ->whereColumn('tl.transaction_id', 'fs_transactions.transaction_id')
                    ->whereRaw('tl.quantity > COALESCE(returned_data.returned_qty, 0)');
            });
    }

    protected function getFilters(): array
    {
        return [
            'fs_transactions.trx_number'
        ];
    }

    public function take(): int
    {
        return 10;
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
                'id' => $record->transaction_id,
                'text' => $record->trx_number.' '.Carbon::parse($record->order_date)->format('d/m/Y').' '.$record->total_amount.' '.$record->currency_code,
            ];
        })->toArray();
    }
}
