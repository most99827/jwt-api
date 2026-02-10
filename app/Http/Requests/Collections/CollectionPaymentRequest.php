<?php

namespace App\Http\Requests\Collections;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CollectionPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'transaction_ids'   => ['required', 'array'],
            'remain_amounts'    => ['required', 'array'],
            'site_ids'          => ['required', 'array'],
            'customer_ids'      => ['required', 'array'],
            'currency_code'     => ['required', 'array'],
            'trx_numbers'       => ['required', 'array'],
            'due_date'          => ['required', 'array'],
            'transaction_ids.*' => [
                'required',
                'numeric',
                Rule::exists('fs_transactions', 'transaction_id')
                    ->whereNot('remain_amount', 0)
            ],
            'site_ids.*' => [
                'required',
                'numeric',
                'exists:fs_i_lkp_customer_sites,site_id'
            ],
            'customer_ids.*' => [
                'required',
                'numeric',
                Rule::exists('fs_i_lkp_customers', 'customer_id')
                    ->where('cash_credit', 'credit')
            ],
            'remain_amounts.*' => [
                'required',
                'numeric',
                'min:0.01',
            ],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $transactionIds = $this->input('transaction_ids');
            $amountsSent = $this->input('remain_amounts');

            if (!is_array($transactionIds) || !is_array($amountsSent)) {
                return;
            }
            $transactions = \DB::table('fs_transactions')
                ->whereIn('transaction_id', $transactionIds)
                ->pluck('remain_amount', 'transaction_id');

            foreach ($transactionIds as $index => $id) {
                $userAmount = $amountsSent[$index] ?? 0;
                $actualRemain = $transactions[$id] ?? 0;

                if ($userAmount > $actualRemain) {
                    $validator->errors()->add(
                        "remain_amounts.$index",
                        "$userAmount is more than the remain amount"
                    );
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'site_ids.*.required'           => 'Each invoice must have a site.',
            'site_ids.*.exists'             => 'One of the selected sites is invalid.',
            'customer_ids.*.required'       => 'Each invoice must have a customer.',
            'transaction_ids.*.required'    => 'Transaction ID is missing for some items.',
            'remain_amounts.*.required'      => 'Amount is missing for some items.',
            'trx_numbers.*.required'        => 'Invoice number is missing for some items.',
            'due_date.*.required'           => 'Due Date is missing for some items.',
        ];
    }
}
