<?php

namespace App\Actions\Collection;

use Throwable;
use App\Enums\VisitActivity;
use Illuminate\Support\Facades\DB;
use App\Models\Collection\Collection;
use App\Services\Visit\SaveVisitActivity;
use App\DTOs\Visit\VisitActivityData;

class CollectionPaymentAction
{
    /**
     * @throws \Throwable
     */
    public function __invoke(array $data): int
    {
        $salesrepId = auth('api')->user()->salesrep_id;
        if (!$salesrepId) {
            throw new \RuntimeException('User is not a sales representative');
        }
        return DB::transaction(function () use ($data, $salesrepId) {

            $collection = $this->createCollection($data, $salesrepId);
            $this->insertCollectionPayment(
                $collection->receipt_id,
                $data['methods'],
                $data['total_amount'],
                $salesrepId
            );
            $insertedCount = $this->attachInvoicesAndUpdateInvoices(
                $collection->receipt_id,
                $data['transaction_ids'],
                $data['remain_amounts'],
                $data['currency_code'],
                $salesrepId
            );

            $visitActivityData = new VisitActivityData(
                siteId: (int) $data['site_id'],
                activityCode: VisitActivity::COLLECTION->value,
                moduleId: $collection->receipt_id,
            );

            (new SaveVisitActivity())->execute($visitActivityData);

            return $insertedCount;
        });
    }


    private function createCollection(array $data, int $salesrepId)
    {
        return Collection::create([
            'receipt_num'           => $this->generateReceiptNumber(),
            'salesrep_id'           => $salesrepId,
            'customer_id'           => $data['customer_id'],
            'site_id'               => $data['site_id'],
            'receipt_date'          => now(),
            'currency_code'         => $data['currency_code'],
            'amount'                => $data['total_amount'],
            'created_by'            => $salesrepId,
            'updated_by'            => $salesrepId,
        ]);
    }
    private function attachInvoicesAndUpdateInvoices(
        int $receiptId,
        array $transactionIds,
        array $paidAmounts,
        string $currencyCode,
        int $salesrepId
    ): int {
        if (count($transactionIds) !== count($paidAmounts)) {
            throw new \InvalidArgumentException('Number of transactions does not match');
        }
        $now = now();
        $records = [];
        $totalInserted = 0;

        foreach ($transactionIds as $index => $trxId) {
            $amount = (float) ($paidAmounts[$index]);
            $records[] = [
                'receipt_id'    => $receiptId,
                'invoice_id'    => $trxId,
                'currency_code' => $currencyCode,
                'amount'        => $amount,
                'created_at'    => $now,
                'created_by'    => $salesrepId,
                'updated_at'    => $now,
                'updated_by'    => $salesrepId,
            ];
            $this->updateRemainAmount($trxId, $amount);
            $totalInserted++;
        }
        if ($records !== []) {
            DB::table('fs_collect_invoices')->insert($records);
        }
            return $totalInserted;
    }
    private function insertCollectionPayment($collectionId, array $payments, $totalAmount, int $salesrepId)
    {
        $dataToInsert = [];
        foreach ($payments as $payment) {
            $dataToInsert[] = [
                'collection_id'     => $collectionId,
                'collection_amount' => $totalAmount,
                'reference_no'      => $payment['reference_number'] ?? null,
                'paid_amount'       => (float) ($payment['amount'] ?? null),
                'payment_method_id' => $payment['method_id'],
                'charge'            => $payment['charge'] ?? null,
                'reference_date'    => now(),
                'created_by'        => $salesrepId,
                'updated_by'        => $salesrepId,
                'created_at'        => now(),
                'updated_at'        => now()
            ];
        }
        if (!empty($dataToInsert)) {
            DB::table('fs_collection_payment')->insert($dataToInsert);
        }
    }

    private function updateRemainAmount($trxId, $amount): void
    {
        DB::table('fs_transactions')
            ->where('transaction_id', $trxId)
            ->decrement('remain_amount', $amount);
    }

    private function generateReceiptNumber(): string
    {
        return 'RCPT-' . now()->format('YmdHis') . random_int(100, 999);
    }
}
