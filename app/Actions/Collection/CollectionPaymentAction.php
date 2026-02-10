<?php

namespace App\Actions\Collection;

use Illuminate\Support\Facades\DB;

class CollectionPaymentAction
{
    /**
     * @throws \Throwable
     */
    public function execute(array $data)
    {
        try {
            return DB::transaction(function () use ($data) {
                $insertedRows = 0;
                $salesrepId = auth('api')->user()->salesrep_id;

                foreach ($data['transaction_ids'] as $index => $trxId) {
                    $paidAmount = $data['remain_amounts'][$index];
                    DB::table('fs_collections')->insert([
                        'receipt_num'   => $data['trx_numbers'][$index],
                        'salesrep_id'   => $salesrepId,
                        'customer_id'   => $data['customer_ids'][$index],
                        'site_id'       => $data['site_ids'][$index],
                        'receipt_date'  => $data['due_date'][$index] ?? now(),
                        'currency_code' => $data['currency_code'][$index],
                        'amount'        => $data['remain_amounts'][$index],
                        'created_at'    => now(),
                        'created_by'    => $salesrepId,
                        'updated_at'    => now(),
                        'updated_by'    => $salesrepId,
                    ]);
                    $this->updateRemainAmount($trxId, $paidAmount);
                    $insertedRows++;
                }
                return $insertedRows;
            });
        } catch (\Throwable $e) {
             throw $e;
        }
    }

    private function updateRemainAmount($trxId, $amount)
    {
        DB::table('fs_transactions')
            ->where('transaction_id', $trxId)
            ->decrement('remain_amount', $amount);
    }
}
