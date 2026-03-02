<?php

namespace App\Http\Requests\Collections;

use App\Enums\InvoiceType;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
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
            'currency_code'                     => ['required'],
            'transaction_ids'                   => ['required', 'array'],
            'remain_amounts'                    => ['required', 'array'],
            'trx_numbers'                       => ['required', 'array'],
            'due_date'                          => ['nullable', 'array'],
            'total_amount'                      => ['required', 'numeric', 'min:0.01'],
            'methods'                           => ['required', 'array'],
            'methods.*.amount'                  => ['required', 'numeric'],
            'methods.*.reference_number'        => ['nullable', 'string'],
            'methods.*.charge'                  => ['nullable'],
            'methods.*.method_id'               => ['required'],
            'transaction_ids.*' => [
                'required',
                'numeric',
                Rule::exists('fs_transactions', 'transaction_id')
                    ->whereNot('remain_amount', 0)
            ],
            'site_id' => [
                'required',
                'numeric',
                'exists:fs_i_lkp_customer_sites,site_id'
            ],
            'customer_id' => [
                'required',
                'numeric',
                Rule::exists('fs_i_lkp_customers', 'customer_id')
                // ->where('cash_credit', InvoiceType::CREDIT->value)
            ],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $transactionIds = $this->input('transaction_ids');
            $amountsSent = $this->input('remain_amounts');
            $methods = $this->input('methods');

            if (!is_array($transactionIds) || !is_array($amountsSent)) {
                return;
            }

            $totalInvoicesRemain = DB::table('fs_transactions')
                ->whereIn('transaction_id', $transactionIds)
                ->sum('remain_amount');

            $totalPaid = collect($methods)->reduce(function ($carry, $method) {
                $amount = (float) ($method['amount'] ?? 0);
                $charge = (float) ($method['charge'] ?? 0);
                return $carry + ($amount - $charge);
            }, 0);

            if (round($totalPaid, 2) > round($totalInvoicesRemain, 2)) {
                $validator->errors()->add(
                    'total_paid',
                    ___("The total paid amount (:totalPaid) exceeds the total remaining amount of invoices (:totalInvoiceRemain).", [
                        'totalPaid' => $totalPaid,
                        'totalInvoiceRemain' => $totalInvoicesRemain
                    ])
                );
            }

            if (round($totalPaid, 2) < round($totalInvoicesRemain, 2)) {
                $validator->errors()->add(
                    'total_paid',
                    ___("The total paid amount (:totalPaid) not equal to the total remaining amount of invoices (:totalInvoicesRemain).", [
                        'totalPaid' => $totalPaid,
                        'totalInvoicesRemain' => $totalInvoicesRemain
                    ])
                );
            }
        });
    }

//    public function messages(): array
//    {
//        return [
//            'site_id.required'              => ___('Site is required'),
//            'customer_id.required'          => ___('Customer is required'),
//            'transaction_ids.*.required'    => ___('Transaction ID is missing for some items.'),
//            'trx_numbers.*.required'        => ___('Invoice number is missing for some items.'),
//            'due_date.*.required'           => ___('Due Date is missing for some items.'),
//            'total_amount.required'         => ___('Total amount is required'),
//            'methods.required'              => ___('Please provide payment details.'),
//            'methods.*.amount.required'     => ___('Amount is missing for some payment methods.'),
//            'methods.*.amount.min'          => ___('Amount must be at least 0.'),
//            'methods.*.method_id.required' => ___('Payment method type is missing.'),
//        ];
//    }
//
//    public function attributes(): array
//    {
//        return [
//            'currency_code' => ___('currency code'),
//            'remain_amounts.*' => ___('remain amount'),
//            'trx_numbers.*' => ___('invoice number'),
//            'due_date.*' => ___('due date'),
//            'total_amount.*' => ___('total amount'),
//            'methods' => ___('methods'),
//            'methods.*.amount' => ___('amount'),
//            'methods.*.reference_number' => ___('reference number'),
//            'methods.*.charge' => ___('charge'),
//            'methods.*.method_id' => ___('payment method type'),
//            'transaction_ids.*' => ___('transaction id'),
//            'site_id' => ___('site'),
//            'customer_id' => ___('customer'),
//        ];
//    }
}
