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
                foreach ($data['transaction_ids'] as $index => $trxId) {
                    DB::table('fs_collections')->insert([
                        'receipt_num' => $data['trx_numbers'][$index],
                        'salesrep_id' => auth('api')->user()->salesrep_id,
                        'customer_id' => $data['customer_ids'][$index],
                        'site_id' => $data['site_ids'][$index],
                        'receipt_date' => $data['due_date'][$index] ?? now(),
                        'currency_code' => $data['currency_code'][$index],
                        'amount' => $data['amounts'][$index],
                        'created_at' => now(),
                        'created_by' => auth('api')->user()->salesrep_id,
                        'updated_at' => now(),
                        'updated_by' => auth('api')->user()->salesrep_id,
                    ]);
                    $insertedRows++;
                }
                return $insertedRows;
            });
        } catch (\Throwable $e) {
             throw $e;
        }
    }
}
