<?php

namespace App\Http\Requests\Visit\Order;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;
use App\DTOs\Visit\Order\CreateOrderDTO;
use App\Enums\StockSource;

class CreateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id'     => ['required', 'numeric'],
            'customer_id' => ['required', 'numeric'],
            'invoice_type' => ['required', 'in:CREDIT,CASH'],
            'currency_code' => ['required', 'string', 'exists:fs_lookups,lookup_code,lookup_type,CURRENCY_CODE'],
            'order_value' => ['required', 'numeric'],
            'price_list_id' => ['required', 'numeric', 'exists:fs_i_lkp_price_lists,price_list_id'],
            'order_items' => ['required', 'array', 'min:1'],
            'order_items.*.product_id'       => ['required', 'numeric'],
            'order_items.*.ordered_quantity' => ['required', 'numeric'],
            'order_items.*.ordered_quantity_by_secondary' => ['required', 'numeric'],
            'order_items.*.unit_price'      => ['required', 'numeric'],
            'order_items.*.sales_price'      => ['required', 'numeric'],
            'order_items.*.uom_id'            => ['required', 'numeric'],
            'order_items.*.product_name'      => ['nullable', 'string'],
        ];
    }

    public function toDTO(): CreateOrderDTO
    {
        return CreateOrderDTO::fromArray($this->validated());
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            if ($this->validateCustomerRoute($validator) && $this->validateVisitExists($validator)) {
                $this->validateCreditLimit($validator);
                $this->validateStockAvailability($validator);
            }
        });
    }

    private function validateCustomerRoute(Validator $validator): bool
    {
        $validCustomer = DB::table('fs_route_customers')
            ->join('fs_sales_routes', 'fs_route_customers.route_id', '=', 'fs_sales_routes.route_id')
            ->where('fs_sales_routes.status', 'Y')
            ->where('fs_route_customers.site_id', $this->site_id)
            ->where('fs_route_customers.customer_id', $this->customer_id)
            ->exists();

        if (! $validCustomer) {
            $validator->errors()->add('site_id', ___('This customer is not assigned to an active route.'));
            return false;
        }

        return true;
    }

    private function validateVisitExists(Validator $validator): bool
    {
        $visit = DB::table('fs_sales_visits')
            ->where([
                'site_id' => $this->site_id,
                'customer_id' => $this->customer_id,
                'salesrep_id' => auth('api')->user()->salesrep_id
            ])
            ->whereNull('end_date')
            ->exists();

        if (! $visit) {
            $validator->errors()->add('site_id', ___('Visit not found.'));
            return false;
        }

        return true;
    }

    private function validateCreditLimit(Validator $validator): void
    {
        if ($this->invoice_type !== 'CREDIT') {
            return;
        }

        $creditLimit = DB::table('fs_i_lkp_customers')
            ->where('customer_id', $this->customer_id)
            ->value('credit_limit');

        if ($this->order_value >= $creditLimit) {
            $validator->errors()->add(
                'order_value',
                ___("The order value (:val) must be less than the customer's credit limit (:limit).", [
                    'val' => $this->order_value,
                    'limit' => $creditLimit
                ])
            );
        }
    }

    private function validateStockAvailability(Validator $validator): void
    {
        $orderItems = collect($this->order_items);
        $productIds = $orderItems->pluck('product_id')->unique();
        $uomIds     = $orderItems->pluck('uom_id')->unique();

        $vanStock = DB::table('v_van_stock')
            ->whereIn('product_id', $productIds)
            ->whereIn('prim_uom_id', $uomIds)
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->where('source_code', StockSource::WAREHOUSE->value)
            ->select('product_id', 'prim_uom_id', 'prim_quantity')
            ->get();

        foreach ($orderItems as $index => $item) {
            $productName = isset($item['product_name']) ? '"' . $item['product_name'] . '"' : 'This product';

            $stockRow = $vanStock->first(fn($row) => $row->product_id == $item['product_id'] && $row->prim_uom_id == $item['uom_id']);

            if (! $stockRow) {
                $validator->errors()->add("order_items.$index.product_id", ___(":product is not available in van stock.", ['product' => $productName]));                continue;
            }

            if ($item['ordered_quantity'] > $stockRow->prim_quantity) {
                $validator->errors()->add(
                    "order_items.$index.ordered_quantity",
                    ___("Requested quantity for :product (:req) exceeds available stock (:avail).", [
                        'product' => $productName,
                        'req' => $item['ordered_quantity'],
                        'avail' => $stockRow->prim_quantity
                    ])
                );
            }
        }
    }

//    public function messages(): array
//    {
//        return [
//            'site_id.required' => 'Site is required.',
//            'customer_id.required' => 'Customer is required.',
//            'order_items.required' => 'Order items are required.',
//            'order_items.min' => 'At least one order item is required.',
//            'order_items.*.product_id.required' => 'Product is required.',
//            'order_items.*.ordered_quantity.required' => 'Quantity is required.',
//            'order_items.*.unit_price.required' => 'Unit price is required.',
//            'order_items.*.sales_price.required' => 'Sales price is required.',
//            'order_items.*.uom_id.required' => 'Unit of measure is required.',
//        ];
//    }
//
//    public function attributes()
//    {
//        return [
//            'site_id' => ___('Site'),
//            'customer_id' => ___('Customer'),
//            'invoice_type' => ___('Invoice type'),
//            'currency_code' => ___('Currency Code'),
//            'order_value' => ___('Order value'),
//            'price_list_id' => ___('Price List Id'),
//            'order_items' => ___('Order Items'),
//            'order_items.product_id' => ___('Product ID'),
//            'order_items.*.ordered_quantity' => ___('Order Quantity'),
//            'order_items.*.ordered_quantity_by_secondary' => ___('Order Quantity by Secondary'),
//            'order_items.*.unit_price' => ___('Order Unit Price'),
//            'order_items.*.uom_id' => ___('Order Unit of measure'),
//            'order_items.*.product_name' => ___('Order Product Name'),
//            'order_items.*.sales_price' => ___('Order Sales Price'),
//        ];
//    }
}
