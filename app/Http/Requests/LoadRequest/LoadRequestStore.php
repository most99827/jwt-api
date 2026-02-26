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
            'is_unload' => ['nullable', 'boolean'],
            'is_loaded' => ['nullable', 'boolean'],
            'products' => ['required', 'array', 'min:1'],
            'products.*.product_id' => ['required', Rule::exists('fs_i_lkp_products', 'product_id')],
            'products.*.primary_uom_id' => ['required', Rule::exists('fs_i_lkp_uoms', 'uom_id')],
            'products.*.primary_qty' => ['required', 'numeric', 'gt:0'],
            'products.*.secondary_uom_id' => ['required', Rule::exists('fs_i_lkp_uoms', 'uom_id')],
            'products.*.secondary_qty' => ['required', 'numeric', 'gt:0'],
            'products.*.piece_is_primary' => ['required', 'boolean'],
            'products.*.reason' => [Rule::requiredIf(fn() => $this->boolean('is_unload')), 'integer'],
            'source_code' => [
                Rule::requiredIf(fn() => $this->boolean('is_unload')),
                'string',
                Rule::in(array_column(StockSource::cases(), 'value'))
                ],
            ];
    }

    public function messages(): array
    {
        return [
            'products.required' => __('Please add at least one product.'),
            'products.*.product_id.required' => __('Product selection is required.'),
            'products.*.product_id.exists' => __('The selected product is invalid.'),
            'products.*.primary_uom_id.required' => __('Primary unit of measure is required.'),
            'products.*.primary_uom_id.exists' => __('The selected primary unit is invalid.'),
            'products.*.primary_qty.required' => __('Primary quantity is required.'),
            'products.*.primary_qty.numeric' => __('Primary quantity must be a number.'),
            'products.*.primary_qty.gt' => __('Primary quantity must be greater than 0.'),
            'products.*.secondary_uom_id.required' => __('Secondary unit of measure is required.'),
            'products.*.secondary_uom_id.exists' => __('The selected secondary unit is invalid.'),
            'products.*.secondary_qty.required' => __('Secondary quantity is required.'),
            'products.*.secondary_qty.numeric' => __('Secondary quantity must be a number.'),
            'products.*.secondary_qty.gt' => __('Secondary quantity must be greater than 0.'),
            'products.*.piece_is_primary.required' => __('Please specify the primary piece type.'),
            'products.*.piece_is_primary.boolean' => __('Primary piece type must be true or false.'),
            'products.*.reason.integer' => __('Reason must be a valid number.'),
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
        if ($this->boolean('is_loaded')) {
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
                ->where('source_code', $this->source_code)
                ->whereIn('product_id', $productsId)
                ->get()
                ->keyBy('product_id');

            foreach ($this->products as $index => $item) {
                $productId = $item['product_id'];
                $vanStock = $allVanStocks->get($productId);

                if (!$vanStock) {
                    $validator->errors()->add("products.$index.product_id", "This product is not available in the van stock.");
                    continue;
                }

                $uomRate = (float)$vanStock->conversion_rate;
                $toUomId = (int)$vanStock->to_uom_id;

                $availableInSmallestUom = ((int)$vanStock->prim_uom_id === $toUomId)
                    ? (float)$vanStock->prim_quantity
                    : (float)$vanStock->prim_quantity * $uomRate;

                $requestedInSmallestUom = 0;
                $primaryQty = (float)($item['primary_qty'] ?? 0);
                $primaryUomId = (int)($item['primary_uom_id'] ?? 0);

                if ($primaryQty > 0) {
                    $requestedInSmallestUom = ($primaryUomId === $toUomId)
                        ? $primaryQty
                        : $primaryQty * $uomRate;
                }

                if ($requestedInSmallestUom > ($availableInSmallestUom + 0.01)) {
                    $validator->errors()->add(
                        __('The requested quantity for :product exceeds the available van stock. (Available: :qty Pieces)', [
                            'product' => $vanStock->product_code,
                            'qty' => round($availableInSmallestUom, 2)
                        ])
                    );
                }
            }
        });
    }
}
