<?php

declare(strict_types=1);

namespace App\Actions\Visit\Order;

use App\Models\Transaction\Transaction;
use App\Models\Collection\Collection;
use App\Models\Collection\CollectInvoice;
use App\Enums\InvoiceType;
use App\DTOs\Visit\Order\CreateOrderDTO;
use App\Services\Visit\SaveVisitActivity;
use App\Enums\VisitActivity;

class HandlePaymentAction
{
    public function execute(Transaction $transaction, CreateOrderDTO $dto, \App\Models\Visit\Visit $visit): void
    {
        if ($dto->invoiceType !== InvoiceType::CASH->value) {
            return;
        }

        $collection = $this->createCollection(transaction: $transaction);
        $this->createCollectionInvoice(collection: $collection, transaction: $transaction);

        // SaveVisitActivity::execute(
        //     $visit,
        //     VisitActivity::COLLECTION,
        //     $collection->receipt_id
        // );
    }

    private function createCollection(Transaction $transaction): Collection
    {
        return Collection::create([
            'receipt_num'   => $this->generateReceiptNumber(),
            'salesrep_id'   => $transaction->salesrep_id,
            'customer_id'   => $transaction->customer_id,
            'site_id'       => $transaction->site_id,
            'receipt_date'  => $transaction->trx_date,
            'currency_code' => 'EGP',
            'amount'        => $transaction->total_amount,
            'created_by'    => $transaction->created_by,
            'updated_by'    => $transaction->updated_by,
            'created_at'    => $transaction->created_at,
            'updated_at'    => $transaction->updated_at,
        ]);
    }

    private function createCollectionInvoice(Collection $collection, Transaction $transaction): void
    {
        CollectInvoice::create([
            'receipt_id'    => $collection->receipt_id,
            'invoice_id'    => $transaction->transaction_id,
            'currency_code' => 'EGP',
            'amount'        => $collection->amount,
            'created_by'    => $collection->created_by,
            'updated_by'    => $collection->updated_by,
            'created_at'    => $collection->created_at,
            'updated_at'    => $collection->updated_at,
        ]);
    }

    private function generateReceiptNumber(): string
    {
        return 'RCPT-' . now()->format('YmdHis') . random_int(100, 999);
    }
}
