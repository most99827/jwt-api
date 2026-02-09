<?php

namespace App\Http\Requests\Visit;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EndVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => ['required', 'numeric', 'exists:fs_i_lkp_customer_sites,site_id'],
        ];
    }

    public function messages(): array
    {
        return [
            'site_id.required' => 'Site is required.',
        ];
    }
}
