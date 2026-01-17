<?php

declare(strict_types=1);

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
        $rules = [
            'products' => ['required', 'array', 'min:1'],
            'products.*.product_id' => ['required', Rule::exists('fs_i_lkp_products', 'product_id')],
            'products.*.primary_uom_id' => ['required', Rule::exists('fs_i_lkp_uoms', 'uom_id')],
            'products.*.primary_qty' => ['required', 'numeric', 'min:0'],
            'products.*.secondary_uom_id' => ['required', Rule::exists('fs_i_lkp_uoms', 'uom_id')],
            'products.*.secondary_qty' => ['required', 'numeric', 'min:0'],
            'products.*.piece_is_primary' => ['nullable', 'boolean'],
            'products.*.van_id' => ['required', Rule::exists('fs_i_lkp_vans', 'van_id')],
            'products.*.reason' => ['nullable', 'string', 'max:255']
        ];
        if ($this->boolean('is_loaded')) {
            $rules['products.*.piece_is_primary'] = ['required', 'boolean'];
        }
        return $rules;
    }
}
