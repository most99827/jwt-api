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

    public function messages(): array
    {
        return [
            'site_id.required' => 'Site is required.',
            'customer_id.required' => 'Customer is required.',
            'route_id.required' => 'Route is required.',
            'is_planned.required' => 'Is planned is required.',
        ];
    }
}
