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
            'amounts'           => ['required', 'array'],
            'site_ids'          => ['required', 'array'],
            'customer_ids'      => ['required', 'array'],
            'currency_code'     => ['required', 'array'],
            'trx_numbers'       => ['required', 'array'],
            'transaction_ids.*' => ['required', 'numeric'],
            'due_date'          => ['nullable', 'array'],
            'site_ids.*' => [
                'required',
                'numeric',
                'exists:fs_i_lkp_customer_sites,site_id'
            ],
            'customer_ids.*' => [
                'required',
                'numeric',
                Rule::exists('fs_i_lkp_customers', 'customer_id')->where('cash_credit', 'credit')
            ],
            'amounts.*' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'site_ids.*.required' => 'Each invoice must have a site.',
            'site_ids.*.exists'   => 'One of the selected sites is invalid.',
            'customer_ids.*.required' => 'Each invoice must have a customer.',
            'transaction_ids.*.required' => 'Transaction ID is missing for some items.',
        ];
    }
}
