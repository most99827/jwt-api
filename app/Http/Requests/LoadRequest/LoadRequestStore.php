<?php

declare(strict_types=1);

namespace App\Http\Requests\LoadRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use DB;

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

//    private function getVanStock() {
//        return DB::table('fs_van_stock')
//            ->where('van_id', \Auth::user()->van()->first()->van_id)
//            ->whereIn('product_id', collect($this->products)->pluck('product_id'))
//            ->get()
//            ->keyBy('product_id');
//    }

    public function withValidator($validator): void
    {
        $vanId = \Auth::user()->van()->first()->van_id;
        $validator->after(function ($validator) use ($vanId) {
            foreach ($this->products as $index => $item) {
                $vanStock = DB::table('fs_van_stock')
                    ->where('van_id', $vanId)
                    ->where('product_id', $item['product_id'])
                    ->first();

                if (!$vanStock) {
                    $validator
                        ->errors()
                        ->add("products.$index.product_id", "This product is not available in the van stock.");
                    continue;
                }
                $product = DB::table('v_van_stock')
                    ->where('van_id', $vanId)
                    ->where('product_id', $item['product_id'])
                    ->first();
                $uomRate = $product->conversion_rate;

                $requestedTotalPieces = ($item['primary_qty'] * $uomRate) + $item['secondary_qty'];

                $availableTotalPieces = ($vanStock->prim_quantity * $uomRate) + $vanStock->sec_quantity;

                if ($requestedTotalPieces > $availableTotalPieces) {
                    $validator->errors()->add(
                        "products.$index.primary_qty",
                        "The requested quantity for [{$product->name}] exceeds the available van stock (Max: $availableTotalPieces pieces)."
                    );
                }
            }
        });
    }
}
