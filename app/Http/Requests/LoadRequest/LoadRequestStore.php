<?php

namespace App\Http\Requests\LoadRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LoadRequestStore extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'products' => ['required', 'array','min:1'],
            'products.*.product_id' => ['required', Rule::exists('fs_i_lkp_products', 'product_id')],
            'products.*.quantity' => ['required', 'integer', 'min:1']
        ];
    }
}
