<?php

namespace App\Http\Requests\Visit;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StartVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => ['required', 'numeric', 'exists:fs_i_lkp_customer_sites,site_id'],
            'customer_id' => ['required', 'numeric', 'exists:fs_i_lkp_customer_sites,customer_id'],
            'is_planned' => ['required', 'in:Y,N'],
            'route_id' => ['required', 'numeric', Rule::exists('fs_sales_routes', 'route_id')->where('status', 'Y')->where('salesrep_id', auth('api')->user()->salesrep_id)],
        ];
    }

//    public function messages(): array
//    {
//        return [
//            'site_id.required' => ___('Site is required.'),
//            'customer_id.required' => ___('Customer is required.'),
//            'route_id.required' => ___('Route is required.'),
//            'is_planned.required' => ___('Is planned is required.'),
//        ];
//    }
//
//    public function attributes(): array
//    {
//        return [
//            'site_id' => ___('Site'),
//            'customer_id' => ___('Customer'),
//            'is_planned' => ___('Is planned'),
//            'route_id' => ___('Route'),
//        ];
//    }
}
