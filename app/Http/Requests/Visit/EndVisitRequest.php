<?php

namespace App\Http\Requests\Visit;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use App\Enums\VisitActivity;
use App\Enums\TDXClass;
use App\Enums\InvoiceType;

class EndVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => ['required', 'numeric'],
            'status' => ['required', 'string', 'in:COMPLETED,CANCELLED'],
            'visit_id' => ['required', 'numeric', 'exists:fs_sales_visits,visit_id'],
            'note' => ['nullable', 'string'],
        ];
    }

//    public function messages(): array
//    {
//        return [
//            'site_id.required' => ___('Site is required.'),
//        ];
//    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $siteId = (int) $this->validated()['site_id'];

            $site = DB::table('fs_i_lkp_customer_sites as s')
                ->join('fs_i_lkp_customers as c', 's.customer_id', '=', 'c.customer_id')
                ->where('s.site_id', $siteId)
                ->select('s.customer_id', 'c.cash_credit')
                ->first();

            if (!$site) {
                $validator->errors()->add('site_id', ___('Site not found.'));
                return;
            }

            $visit = DB::table('fs_sales_visits')
                ->where([
                    'site_id' => $siteId,
                    'customer_id' => $site->customer_id,
                    'salesrep_id' => auth('api')->user()->salesrep_id
                ])
                ->whereNull('end_date')
                ->select('visit_id')
                ->first();

            if (!$visit) {
                $validator->errors()->add('site_id', ___('Visit not found.'));
                return;
            }

            if ($site->cash_credit !== InvoiceType::CASH->value) {
                return;
            }

            $orderIds = DB::table('fs_visit_activities')
                ->where([
                    'visit_id' => $visit->visit_id,
                    'activity_id' => VisitActivity::ORDER->id(),
                    'module_code' => VisitActivity::ORDER->value
                ])
                ->pluck('module_id');

            if ($orderIds->count() > 0) {
                $invoices = DB::table('fs_transactions')
                    ->whereIn('order_id', $orderIds)
                    ->where([
                        'trx_class' => TDXClass::INV->value,
                        'site_id' => $siteId,
                        'due_date' => today(),
                        'customer_id' => $site->customer_id,
                        'salesrep_id' => auth('api')->user()->salesrep_id
                    ])
                    ->where('remain_amount', '>', 0)
                    ->get(['trx_number']);

                if ($invoices->count() > 0) {
                    $validator->errors()->add('invoices', ___('Please pay the invoices :numbers first before ending the visit.', [
                        'numbers' => $invoices->pluck('trx_number')->join(', ')
                    ]));
                }
            }
        });
    }
}
