<?php

declare(strict_types=1);

namespace App\Http\Requests\LoadRequest;

use App\Enums\StockSource;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use DB;
use Auth;

class LoadRequestStore extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'products' => ['required', 'array', 'min:1'],
            'products.*.product_id' => ['required', Rule::exists('fs_i_lkp_products', 'product_id')],
            'products.*.is_loaded' => ['nullable', 'boolean'],
            'products.*.is_unload' => ['nullable', 'boolean'],
            'products.*.primary_uom_id' => ['required', Rule::exists('fs_i_lkp_uoms', 'uom_id')],
            'products.*.primary_qty' => ['required', 'numeric', 'gt:0'],
            'products.*.secondary_uom_id' => ['required', Rule::exists('fs_i_lkp_uoms', 'uom_id')],
            'products.*.secondary_qty' => ['required', 'numeric', 'gt:0'],
            'products.*.piece_is_primary' => ['required', 'boolean'],
            'products.*.reason' => [Rule::requiredIf(fn() => $this->boolean('is_unload')), 'integer'],
            'products.*.source_code' => [
                Rule::requiredIf(fn() => $this->boolean('is_unload')),
                'string',
                Rule::in(array_column(StockSource::cases(), 'value'))
                ],
            ];
    }

    public function messages(): array
    {
        return [
            'products.required' => 'Please add at least one product.',
            'products.*.product_id.required' => 'Product selection is required.',
            'products.*.product_id.exists' => 'The selected product is invalid.',
            'products.*.primary_uom_id.required' => 'Primary unit of measure is required.',
            'products.*.primary_uom_id.exists' => 'The selected primary unit is invalid.',
            'products.*.primary_qty.required' => 'Primary quantity is required.',
            'products.*.primary_qty.numeric' => 'Primary quantity must be a number.',
            'products.*.primary_qty.gt' => 'Primary quantity must be greater than 0.',
            'products.*.secondary_uom_id.required' => 'Secondary unit of measure is required.',
            'products.*.secondary_uom_id.exists' => 'The selected secondary unit is invalid.',
            'products.*.secondary_qty.required' => 'Secondary quantity is required.',
            'products.*.secondary_qty.numeric' => 'Secondary quantity must be a number.',
            'products.*.secondary_qty.gt' => 'Secondary quantity must be greater than 0.',
            'products.*.piece_is_primary.required' => 'Please specify the primary piece type.',
            'products.*.piece_is_primary.boolean' => 'Primary piece type must be true or false.',
            'products.*.reason.integer' => 'Reason must be a valid number.',
        ];
    }

    public function attributes(): array
    {
        return [
            'products.*.primary_qty' => 'primary quantity',
            'products.*.secondary_qty' => 'secondary quantity',
            'products.*.product_id' => 'product',
            'products.*.primary_uom_id' => 'primary unit',
            'products.*.secondary_uom_id' => 'secondary unit',
        ];
    }

    public function withValidator($validator): void
    {
        $allLoaded = collect($this->products)
            ->every(fn($product) => !empty($product['is_loaded']));

        if ($allLoaded) {
            return;
        }

        $vanId = Auth::user()->van()->first()?->van_id;

        $validator->after(function ($validator) use ($vanId) {
            if (!$vanId || !$this->has('products')) {
                return;
            }
            $productsId = collect($this->products)->pluck('product_id')->unique()->toArray();
            $allVanStocks = DB::table('v_van_stock')
                ->where('van_id', $vanId)
                ->whereIn('product_id', $productsId)
                ->get()
                ->keyBy('product_id');

            foreach ($this->products as $index => $item) {
                $productId = $item['product_id'];
                $vanStock = $allVanStocks->get($productId);

                if (!$vanStock) {
                    $validator
                        ->errors()
                        ->add("products.$index.product_id", "This product is not available in the van stock.");
                    continue;
                }

                $uomRate = (float)$vanStock->conversion_rate;
                $toUomId = (int)$vanStock->to_uom_id;

                $availableInSmallestUom = ((int)$vanStock->prim_uom_id === $toUomId)
                    ? (float)$vanStock->prim_quantity
                    : (float)$vanStock->prim_quantity * $uomRate;

                $requestedInSmallestUom = 0;
                if (isset($item['primary-qty']) && (float)$item['primary-qty'] > 0) {
                    $requestedInSmallestUom = ((int)$item['uom_id'] === $toUomId)
                        ? (float)$item['primary-qty']
                        : (float)$item['primary-qty'] * $uomRate;
                }
                elseif (isset($item['secondary-qty']) && (float)$item['secondary-qty'] > 0) {
                    $requestedInSmallestUom = ((int)$item['uom_id'] === $toUomId)
                        ? (float)$item['secondary-qty']
                        : (float)$item['secondary-qty'] * $uomRate;
                }

                if ($requestedInSmallestUom > ($availableInSmallestUom + 0.01)) {
                    $validator->errors()->add(
                        "products.$index.primary_qty",
                        "The requested quantity for {$vanStock->product_code} exceeds the available van stock"
                    );
                }
            }
        });
    }
}
