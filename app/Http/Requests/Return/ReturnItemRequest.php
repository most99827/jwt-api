<?php declare(strict_types=1);

namespace App\Http\Requests\Return;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use Illuminate\Validation\Rule;
use App\Models\Visit\Visit;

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
            'order_value' => ['required', 'numeric', 'min:0.1'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', Rule::exists('fs_i_lkp_products', 'product_id')],
            'items.*.ordered_quantity' => ['required', 'numeric', 'min:0.1'],
            'items.*.ordered_quantity_by_secondary' => ['required', 'numeric', 'min:0.1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0.1'],
            'items.*.sales_price' => ['required', 'numeric', 'min:0.1'],
            'items.*.uom_id' => ['required', 'integer'],
            'items.*.price_list_id' => ['required', 'integer'],
            'items.*.secondary_uom_id' => ['required', 'integer'],
            'items.*.transaction_line_id' => ['required','integer'],
            'items.*.transaction_id' => ['required', 'integer'],
            'items.*.product_name' => ['required', 'string', 'min:1', 'max:200'],
            'items.*.reason' => ['required', 'string', 'min:1', 'max:200'],
        ];
    }


    public function after(): array
    {
        return [
            function (Validator $validator) {
                $activeVisit = Visit::where('site_id', $this->input('site_id'))
                    ->where('salesrep_id', auth()->user()->salesrep_id)
                    ->whereNull('end_date')
                    ->first();

                if (!$activeVisit) {
                    $validator->errors()->add(
                        'site_id',
                        'No active visit found for this site. Please start a visit before processing returns.'
                    );
                }
            }
        ];
    }


    public function messages(): array
    {
        return [
            'site_id.required' => 'Site ID is required for processing the return.',
            'site_id.integer' => 'Site ID must be a valid number.',
            'order_value.required' => 'Order value is required.',
            'order_value.numeric' => 'Order value must be a valid number.',
            'order_value.min' => 'Order value must be at least 0.1.',
            'items.required' => 'At least one item must be included in the return.',
            'items.array' => 'Items must be provided as a valid list.',
            'items.min' => 'At least one item is required for the return.',
            'items.*.product_id.required' => 'Product ID is required for each item.',
            'items.*.product_id.exists' => 'The selected product does not exist in our system.',
            'items.*.ordered_quantity.required' => 'Ordered quantity is required for each item.',
            'items.*.ordered_quantity.numeric' => 'Ordered quantity must be a valid number.',
            'items.*.ordered_quantity.min' => 'Ordered quantity must be at least 0.1.',
            'items.*.ordered_quantity_by_secondary.required' => 'Secondary quantity is required for each item.',
            'items.*.ordered_quantity_by_secondary.numeric' => 'Secondary quantity must be a valid number.',
            'items.*.ordered_quantity_by_secondary.min' => 'Secondary quantity must be at least 0.1.',
            'items.*.unit_price.required' => 'Unit price is required for each item.',
            'items.*.unit_price.numeric' => 'Unit price must be a valid number.',
            'items.*.unit_price.min' => 'Unit price must be at least 0.1.',
            'items.*.sales_price.required' => 'Sales price is required for each item.',
            'items.*.sales_price.numeric' => 'Sales price must be a valid number.',
            'items.*.sales_price.min' => 'Sales price must be at least 0.1.',
            'items.*.uom_id.required' => 'Unit of measure is required for each item.',
            'items.*.uom_id.integer' => 'Unit of measure must be a valid number.',
            'items.*.price_list_id.integer' => 'Price list ID must be a valid number.',
            'items.*.price_list_id.required' => 'Price list ID is required for each item.',
            'items.*.secondary_uom_id.required' => 'Secondary unit of measure is required for each item.',
            'items.*.secondary_uom_id.integer' => 'Secondary unit of measure must be a valid number.',
            'items.*.transaction_line_id.required' => 'Transaction line ID is required for each item.',
            'items.*.transaction_line_id.integer' => 'Transaction line ID must be a valid number.',
            'items.*.transaction_id.required' => 'Transaction ID is required for each item.',
            'items.*.transaction_id.integer' => 'Transaction ID must be a valid number.',
            'items.*.product_name.required' => 'Product name is required for each item.',
            'items.*.product_name.string' => 'Product name must be valid text.',
            'items.*.product_name.min' => 'Product name must be at least 1 character.',
            'items.*.product_name.max' => 'Product name cannot exceed 200 characters.',
            'items.*.reason.required' => 'Return reason is required for each item.',
            'items.*.reason.string' => 'Return reason must be valid text.',
            'items.*.reason.min' => 'Return reason must be at least 1 character.',
            'items.*.reason.max' => 'Return reason cannot exceed 200 characters.',
        ];
    }
}
