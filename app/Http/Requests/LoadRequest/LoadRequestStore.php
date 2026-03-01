<?php

declare(strict_types=1);

namespace App\Http\Requests\LoadRequest;

use App\Enums\StockSource;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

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
            'products.required' => ___('Please add at least one product.'),
            'products.*.product_id.required' => ___('Product selection is required.'),
            'products.*.product_id.exists' => ___('The selected product is invalid.'),
            'products.*.primary_uom_id.required' => ___('Primary unit of measure is required.'),
            'products.*.primary_uom_id.exists' => ___('The selected primary unit is invalid.'),
            'products.*.primary_qty.required' => ___('Primary quantity is required.'),
            'products.*.primary_qty.numeric' => ___('Primary quantity must be a number.'),
            'products.*.primary_qty.gt' => ___('Primary quantity must be greater than 0.'),
            'products.*.secondary_uom_id.required' => ___('Secondary unit of measure is required.'),
            'products.*.secondary_uom_id.exists' => ___('The selected secondary unit is invalid.'),
            'products.*.secondary_qty.required' => ___('Secondary quantity is required.'),
            'products.*.secondary_qty.numeric' => ___('Secondary quantity must be a number.'),
            'products.*.secondary_qty.gt' => ___('Secondary quantity must be greater than 0.'),
            'products.*.piece_is_primary.required' => ___('Please specify the primary piece type.'),
            'products.*.piece_is_primary.boolean' => ___('Primary piece type must be true or false.'),
            'products.*.reason.integer' => ___('Reason must be a valid number.'),
        ];
    }

    public function attributes(): array
    {
        return [
            'products.*.primary_qty' => ___('primary quantity'),
            'products.*.secondary_qty' => ___('secondary quantity'),
            'products.*.product_id' => ___('product'),
            'products.*.primary_uom_id' => ___('primary unit'),
            'products.*.secondary_uom_id' => ___('secondary unit'),
            'products.*.piece_is_primary' => ___('piece is primary'),
            'products.*.reason' => ___('reason'),
            'source_code' => ___('source code'),
            'is_unload' => ___('unload'),
            'is_loaded' => ___('load'),
            'van' => ___('van'),
        ];
    }

    public function withValidator($validator): void
    {
        if ($this->boolean('is_loaded')) {
            return;
        }

        $van = Auth::user()->van;

        if (!$van) {
            $validator->errors()->add('van', ___('You do not have a van.'));
            return;
        }

        $vanId = $van->first()->van_id;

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
                    $validator->errors()->add("products.$index.product_id", ___('This product is not available in the van stock.'));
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
                        "products.$index.primary_qty",
                        ___('The requested quantity for :product_code exceeds the available van stock. (Available: :available Pieces)', [
                            'product_code' => $vanStock->product_code,
                            'available' => round($availableInSmallestUom, 2)
                        ])
                    );
                }
            }
        });
    }
}
