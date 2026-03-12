<?php

namespace App\Http\Requests\Collections;

use App\Enums\VanStatus;
use App\Models\Visit\Visit;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;
use Illuminate\Support\Facades\Auth;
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
            'currency_code' => ['required'],
            'transaction_ids' => ['required', 'array'],
            'remain_amounts' => ['required', 'array'],
            'trx_numbers' => ['required', 'array'],
            'due_date' => ['nullable', 'array'],
            'total_amount' => ['required', 'numeric', 'min:0.01'],
            'methods' => ['required', 'array'],
            'methods.*.amount' => ['required', 'numeric', 'min:0'],
            'methods.*.reference_number' => ['nullable', 'numeric'],
            'methods.*.charge' => ['nullable', 'numeric', 'min:0'],
            'methods.*.method_id' => [
                'required',
                'numeric',
                Rule::exists('t_lkp_payment_methods', 'payment_method_id')->where('active_flag', 1)
            ],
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
            ],
            'salesperson_lat' => [
                Rule::requiredIf(function () {
                    return config('location.service_active');
                }),
                'numeric'
            ],
            'salesperson_lon' => [
                Rule::requiredIf(function () {
                    return config('location.service_active');
                }),
                'numeric'
            ],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $this->validateVanStatus($validator);

            $transactionIds = $this->input('transaction_ids');
            $amountsSent = $this->input('remain_amounts');
            $methods = $this->input('methods');
            $siteId = $this->input('site_id');
            $sales_person = auth('api')->user()->salesrep_id;

            $customerSiteExists = DB::table('fs_rep_customers')->where([
                'site_id'     => $siteId,
                'salesrep_id' => $sales_person,
                'is_active'   => 'Y',
            ])->whereNull('end_date')->exists();

            if (!$customerSiteExists) {
                $validator->errors()->add(
                    'site_id',
                    ___('This site is either inactive or not assigned to your route.')
                );
            }

            $activeVisit = Visit::where('site_id', $siteId)
                ->where('salesrep_id', auth('api')->user()->salesrep_id)
                ->whereNull('end_date')
                ->first();

            if (!$activeVisit) {
                $validator->errors()->add(
                    'site_id',
                    ___('No active visit found for this site. Please start a visit before processing returns')
                );
            }

            if (!is_array($transactionIds) || !is_array($amountsSent)) {
                return;
            }

            $totalInvoicesRemain = DB::table('fs_transactions')
                ->whereIn('transaction_id', $transactionIds)
                ->sum('remain_amount');

            $totalPaid = collect($methods)->reduce(function ($carry, $method) {
                $amount = (float)($method['amount'] ?? 0);
                $charge = (float)($method['charge'] ?? 0);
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

    private function validateVanStatus(Validator $validator): void
    {
        $van = Auth::user()->van;

        if (!$van) {
            $validator->errors()->add('van', ___('You do not have a van.'));
            return;
        }

        if (Auth::user()?->van?->lookupVan?->van_status !== VanStatus::ASSIGNED->value) {
            $validator->errors()->add('van', ___('Van status must be assigned.'));
            return;
        }
    }
}
