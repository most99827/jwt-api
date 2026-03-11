<?php

declare(strict_types=1);

namespace App\Http\Requests\Return;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Visit\Visit;
use App\Enums\VanStatus;

class ReturnItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => ['required', 'integer'],
            'salesperson_lat' => [
                'nullable',
                Rule::requiredIf(function () {
                    return config('location.service_active');
                }), 'numeric','between:-90,90'
            ],
            'salesperson_lon' => [
                'nullable',
                Rule::requiredIf(function () {
                    return config('location.service_active');
                }), 'numeric','between:-180,180'
            ],
            'order_value' => ['required', 'numeric', 'gt:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', Rule::exists('fs_i_lkp_products', 'product_id')],
            'items.*.ordered_quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.ordered_quantity_by_secondary' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_price' => ['required', 'numeric', 'gt:0'],
            'items.*.sales_price' => ['required', 'numeric', 'gt:0'],
            'items.*.uom_id' => ['required', 'integer'],
            'items.*.price_list_id' => ['required', 'integer'],
            'items.*.secondary_uom_id' => ['required', 'integer'],
            'items.*.transaction_line_id' => ['required', 'integer'],
            'items.*.transaction_id' => ['required', 'integer'],
            'items.*.product_name' => ['required', 'string', 'min:1', 'max:200'],
            'items.*.reason' => ['required', 'string', 'min:1', 'max:200'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {

                if (Auth::user()?->van?->lookupVan?->van_status !== VanStatus::ASSIGNED->value) {
                    $validator->errors()->add('van', ___('Van status must be assigned or active.'));
                }

                $customerSiteExists = DB::table('fs_rep_customers')->where([
                    'site_id'     => $this->input('site_id'),
                    'salesrep_id' => auth('api')->user()->salesrep_id,
                    'is_active'   => 'Y',
                ])->whereNull('end_date')->exists();

                if (!$customerSiteExists) {
                    $validator->errors()->add(
                        'site_id',
                        ___('This site is either inactive or not assigned to your route.')
                    );
                }
                $activeVisit = Visit::where('site_id', $this->input('site_id'))
                    ->where('salesrep_id', auth()->user()->salesrep_id)
                    ->whereNull('end_date')
                    ->first();

                if (!$activeVisit) {
                    $validator->errors()->add(
                        'site_id',
                        ___('No active visit found for this site. Please start a visit before processing returns')
                    );
                }
            }
        ];
    }
}
