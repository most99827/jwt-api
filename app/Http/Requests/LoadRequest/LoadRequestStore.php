<?php

declare(strict_types=1);

namespace App\Http\Requests\LoadRequest;

use Illuminate\Foundation\Http\FormRequest;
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
            'products.*.primary_uom_id' => ['required', Rule::exists('fs_i_lkp_uoms', 'uom_id')],
            'products.*.primary_qty' => ['required', 'numeric', 'min:0'],
            'products.*.secondary_uom_id' => ['required', Rule::exists('fs_i_lkp_uoms', 'uom_id')],
            'products.*.secondary_qty' => ['required', 'numeric', 'min:0'],
            'products.*.piece_is_primary' => [Rule::requiredIf(fn() => $this->boolean('is_loaded')), 'boolean'],
            'products.*.reason' => ['nullable', 'integer']
        ];
    }

    public function withValidator($validator): void
    {
        if (!$this->boolean('is_loaded')) {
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

                $requestedTotalPieces = 0;
                $availableTotalPieces = 0;

                if ($item['primary_uom_id'] == $vanStock->prim_uom_id) {
                    $requestedTotalPieces = $item['primary_qty'];
                    $availableTotalPieces = $vanStock->prim_quantity;
                } elseif ($item['secondary_uom_id'] == $vanStock->sec_uom_id) {
                    $requestedTotalPieces = $item['secondary_qty'];
                    $availableTotalPieces = $vanStock->sec_quantity;
                }

                if ($requestedTotalPieces > $availableTotalPieces) {
                    $validator->errors()->add(
                        "products.$index.primary_qty",
                        "The requested quantity for {$vanStock->product_code} exceeds the available van stock (Max: $availableTotalPieces Cartons/pieces)."
                    );
                }
            }
        });
    }
}
