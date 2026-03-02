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
                        ___('No active visit found for this site. Please start a visit before processing returns.')
                    );
                }
            }
        ];
    }

//    public function messages(): array
//    {
//        return [
//            'site_id.required' => ___('Site ID is required for processing the return.'),
//            'site_id.integer' => ___('Site ID must be a valid number.'),
//            'order_value.required' => ___('Order value is required.'),
//            'order_value.numeric' => ___('Order value must be a valid number.'),
//            'order_value.min' => ___('Order value must be at least 0.1.'),
//            'items.required' => ___('At least one item must be included in the return.'),
//            'items.array' => ___('Items must be provided as a valid list.'),
//            'items.min' => ___('At least one item is required for the return.'),
//            'items.*.product_id.required' => ___('Product ID is required for each item.'),
//            'items.*.product_id.exists' => ___('The selected product does not exist in our system.'),
//            'items.*.ordered_quantity.required' => ___('Ordered quantity is required for each item.'),
//            'items.*.ordered_quantity.numeric' => ___('Ordered quantity must be a valid number.'),
//            'items.*.ordered_quantity.min' => ___('Ordered quantity must be at least 0.1.'),
//            'items.*.ordered_quantity_by_secondary.required' => ___('Secondary quantity is required for each item.'),
//            'items.*.ordered_quantity_by_secondary.numeric' => ___('Secondary quantity must be a valid number.'),
//            'items.*.ordered_quantity_by_secondary.min' => ___('Secondary quantity must be at least 0.1.'),
//            'items.*.unit_price.required' => ___('Unit price is required for each item.'),
//            'items.*.unit_price.numeric' => ___('Unit price must be a valid number.'),
//            'items.*.unit_price.min' => ___('Unit price must be at least 0.1.'),
//            'items.*.sales_price.required' => ___('Sales price is required for each item.'),
//            'items.*.sales_price.numeric' => ___('Sales price must be a valid number.'),
//            'items.*.sales_price.min' => ___('Sales price must be at least 0.1.'),
//            'items.*.uom_id.required' => ___('Unit of measure is required for each item.'),
//            'items.*.uom_id.integer' => ___('Unit of measure must be a valid number.'),
//            'items.*.price_list_id.integer' => ___('Price list ID must be a valid number.'),
//            'items.*.price_list_id.required' => ___('Price list ID is required for each item.'),
//            'items.*.secondary_uom_id.required' => ___('Secondary unit of measure is required for each item.'),
//            'items.*.secondary_uom_id.integer' => ___('Secondary unit of measure must be a valid number.'),
//            'items.*.transaction_line_id.required' => ___('Transaction line ID is required for each item.'),
//            'items.*.transaction_line_id.integer' => ___('Transaction line ID must be a valid number.'),
//            'items.*.transaction_id.required' => ___('Transaction ID is required for each item.'),
//            'items.*.transaction_id.integer' => ___('Transaction ID must be a valid number.'),
//            'items.*.product_name.required' => ___('Product name is required for each item.'),
//            'items.*.product_name.string' => ___('Product name must be valid text.'),
//            'items.*.product_name.min' => ___('Product name must be at least 1 character.'),
//            'items.*.product_name.max' => ___('Product name cannot exceed 200 characters.'),
//            'items.*.reason.required' => ___('Return reason is required for each item.'),
//            'items.*.reason.string' => ___('Return reason must be valid text.'),
//            'items.*.reason.min' => ___('Return reason must be at least 1 character.'),
//            'items.*.reason.max' => ___('Return reason cannot exceed 200 characters.'),
//        ];
//    }
//
//    public function attributes()
//    {
//        return [
//            'site_id' => ___('Site'),
//            'order_value' => ___('Order Value'),
//            'items' => ___('Items'),
//            'items.*.product_id' => ___('Product ID'),
//            'items.*.ordered_quantity' => ___('Ordered Quantity'),
//            'items.*.ordered_quantity_by_secondary' => ___('Secondary quantity'),
//            'items.*.unit_price' => ___('Unit Price'),
//            'items.*.sales_price' => ___('Sales Price'),
//            'items.*.uom_id' => ___('Unit of measure'),
//            'items.*.price_list_id' => ___('Price List ID'),
//            'items.*.secondary_uom_id' => ___('Secondary unit of measure'),
//            'items.*.transaction_line_id' => ___('Transaction line ID'),
//            'items.*.transaction_id' => ___('Transaction ID'),
//            'items.*.product_name' => ___('Product name'),
//            'items.*.reason' => ___('Return Reason'),
//
//        ];
//    }
}
