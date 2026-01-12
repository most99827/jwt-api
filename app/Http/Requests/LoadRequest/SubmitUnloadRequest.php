<?php

namespace App\Http\Requests\LoadRequest;

use Illuminate\Foundation\Http\FormRequest;

class SubmitUnloadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
//    public function authorize(): bool
//    {
//        return false;
//    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'items'                => 'required|array|min:1',
            'items.*.product_id'   => 'required|integer',
            'items.*.warehouse_id' => 'required|integer',
            'items.*.van_id'       => 'required|integer',
            'items.*.uom_id'       => 'required|integer',
            'items.*.quantity'     => 'required|numeric|min:1',
            'items.*.reason'       => 'required|string|max:100',
        ];
    }
}
